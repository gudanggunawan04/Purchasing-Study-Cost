<?php

namespace Tests\Feature;

use App\Domain\Tooling\ToolingTemplate;
use App\Domain\Tooling\ToolingTotals;
use App\Models\ToolingOffer;
use App\Models\ToolingRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

final class ToolingPortalTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $name, string $role = User::SUPPLIER): User
    {
        return User::create(['name' => $name, 'email' => strtolower($name).'@example.test', 'role' => $role]);
    }

    public function test_activation_rotation_and_entry_points_are_scoped(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/studies')->assertRedirect(route('login'));
        $this->get('/masuk')->assertOk();
        $buyer = $this->account('Buyer', User::BUYER);
        $this->actingAs($buyer)->post('/supplier', ['name' => 'Metalworks', 'email' => 'S@example.test'])
            ->assertRedirect(route('suppliers.index'));
        $url = session('activation');
        $supplier = User::where('role', User::SUPPLIER)->firstOrFail();
        $this->get('/supplier')->assertOk()->assertSee('Salin tautan');
        $this->post(route('suppliers.renew', $supplier))->assertRedirect();
        $newUrl = session('activation');
        $this->post('/keluar')->assertRedirect();
        $this->get($url)->assertNotFound();
        $this->get($newUrl)->assertOk()->assertSee('Metalworks');
        $data = ['password' => 'Truly-Example-42', 'password_confirmation' => 'Truly-Example-42'];
        $this->post($newUrl, $data)->assertRedirect(route('login'));
        $this->post($newUrl, $data)->assertNotFound();
        self::assertTrue(Hash::check($data['password'], $supplier->fresh()->password));
        $this->post('/masuk', ['email' => 'S@example.test', 'password' => $data['password']])->assertRedirect();
        $this->get('/')->assertRedirect(route('offers.index'));
        $this->get('/rfq')->assertForbidden();
        $this->get('/studies')->assertForbidden();
        $this->get('/permintaan')->assertOk();
    }

    public function test_buyer_publishes_multiple_parts_and_supplier_saves_then_submits(): void
    {
        $buyer = $this->account('Buyer', User::BUYER);
        $supplier = $this->account('Press');
        $other = $this->account('Gauges');
        $this->actingAs($buyer)->get('/rfq')->assertOk();
        $this->get('/rfq/baru')->assertOk()->assertSee('Die Height (DH)');
        $operation = ['process' => 'STAMPING', 'condition' => 'NEW', 'detail' => 'DRAW', 'tool' => 'DIE', 'dies' => 2];
        $part = ['kind' => 'NEW PART', 'number' => '001', 'name' => 'Panel', 'operations' => [$operation]];
        $input = ['reference' => 'RFQ-TEST', 'exchange_rate' => '2720.41', 'parts' => [$part, $part],
            'suppliers' => [$supplier->id, $other->id]];
        $this->post('/rfq', $input)->assertSessionHasNoErrors()->assertRedirect();
        $rfq = ToolingRequest::firstOrFail();
        $offer = $rfq->offers()->where('supplier_id', $supplier->id)->firstOrFail();
        $url = route('offers.show', $offer);
        $this->get(route('rfqs.show', $rfq))->assertOk()->assertSee('Gauges');
        $this->get($url)->assertNotFound();
        $this->actingAs($other)->get($url)->assertNotFound();
        $this->put($url, [])->assertForbidden();
        $this->actingAs($supplier)->get('/permintaan')->assertSee('RFQ-TEST')->assertDontSee('Gauges');
        $this->get($url)->assertOk()->assertSee('0,00')->assertSee('Simpan draf')
            ->assertSee('name="lines[0][price]"', false)->assertDontSee('[dies]"', false)
            ->assertDontSee('name="logo"', false);
        $logoUrl = route('offers.logo', $offer);
        $this->put($logoUrl, ['remove_logo' => '1'])->assertForbidden();
        $payload = ['revision' => 0, 'action' => 'draft', 'lines' => [['price' => null], ['price' => '0.00']]];
        $withQuantity = $payload;
        $withQuantity['lines'][0]['dies'] = 99;
        $this->put($url, $withQuantity)->assertSessionHasErrors('lines.0');
        $this->put($url, $payload + ['remove_logo' => '1'])->assertSessionHasErrors('remove_logo');
        self::assertSame(0, $offer->fresh()->revision);
        $this->put($url, $payload)->assertSessionHasNoErrors()->assertRedirect($url);
        self::assertNull($offer->fresh()->lines[0]['price']);
        self::assertSame('0.00', $offer->fresh()->lines[1]['price']);
        $this->put($url, $payload)->assertConflict();
        $payload['action'] = 'submit';
        $payload['revision'] = 1;
        $this->put($url, $payload)->assertSessionHasErrors('lines.0.price');
        $payload['lines'][0]['price'] = '100.25';
        $this->put($url, $payload)->assertSessionHasNoErrors()->assertRedirect();
        $this->get($url)->assertOk()->assertSee('272.721,10')->assertDontSee('Simpan draf');
        $payload['revision']++;
        $this->put($url, $payload)->assertConflict();
        $this->actingAs($buyer)->get(route('rfqs.show', $rfq))->assertOk()->assertSee('272.721,10');
        $this->get($url)->assertOk()->assertSee('Cetak / Simpan PDF')->assertSee('data-total="dies">4</b>', false);
        $this->put($logoUrl, ['remove_logo' => '1'])->assertSessionHasErrors('logo');
    }

    public function test_existing_drafts_use_purchasing_requirements_and_final_quotations_keep_their_history(): void
    {
        $buyer = $this->account('Buyer', User::BUYER);
        $supplier = $this->account('Press');
        $operation = ['process' => 'STAMPING', 'condition' => 'NEW', 'detail' => 'DRAW',
            'tool' => 'DIE', 'dies' => 3, 'category' => 'Purchasing spec'];
        $part = ['kind' => 'NEW PART', 'number' => '001', 'name' => 'Panel', 'operations' => [$operation]];
        $rfq = ToolingRequest::create(['reference' => 'RFQ-A', 'exchange_rate' => '2.50',
            'parts' => [$part], 'created_by' => $buyer->id]);
        $offer = $rfq->offers()->create(['supplier_id' => $supplier->id]);
        $this->actingAs($buyer);
        $logo = UploadedFile::fake()->createWithContent('mark.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aXccAAAAASUVORK5CYII='
        ));
        $this->put(route('offers.logo', $offer), ['logo' => $logo])->assertSessionHasNoErrors()->assertRedirect();
        self::assertStringStartsWith('data:image/png;base64,', $offer->fresh()->logo);

        $offer->lines = [['price' => '8.00', 'dies' => 7, 'category' => 'Earlier spec']];
        $offer->save();
        $this->actingAs($supplier)->get(route('offers.show', $offer))->assertOk()
            ->assertSee('Purchasing spec')->assertDontSee('Earlier spec')->assertSee('value="8.00"', false)
            ->assertSee('data-total="dies">3</b>', false)->assertDontSee('type="file"', false);
        $offer->submitted_at = now();
        $offer->save();
        $this->actingAs($buyer)->get(route('offers.show', $offer))->assertOk()
            ->assertSee('Earlier spec')->assertSee('data-total="dies">7</b>', false)->assertSee('20,00');
    }

    public function test_total_rounds_after_summing_and_never_multiplies_by_tool_count(): void
    {
        $totals = new ToolingTotals([['price' => '.01', 'dies' => 2], ['price' => '.01', 'dies' => 2],
            ['price' => null], ['price' => '0', 'cf' => 1]], '2720.41');
        self::assertSame('27,20', ToolingTotals::display($totals->converted[0]));
        self::assertSame('54,41', ToolingTotals::display($totals->idr));
        self::assertNull($totals->converted[2]);
        self::assertSame('0,00', ToolingTotals::display($totals->converted[3]));
        self::assertSame(['dies' => 4, 'jig' => 0, 'cf' => 1], $totals->quantities);
    }

    public function test_invalid_recipient_or_incomplete_line_cannot_create_an_rfq(): void
    {
        $buyer = $this->account('Buyer', User::BUYER);
        $template = (new ToolingTemplate())->form();
        $template['reference'] = 'RFQ-VALIDATE';
        $template['parts'][0]['number'] = '001';
        $template['parts'][0]['name'] = 'Panel';
        $template['suppliers'] = [$buyer->id];
        $this->actingAs($buyer)->post('/rfq', $template)->assertSessionHasErrors('suppliers.0');
        $template['suppliers'] = [$this->account('Supplier')->id];
        unset($template['parts'][0]['operations'][0]['detail']);
        $this->post('/rfq', $template)->assertSessionHasErrors('parts.0.operations.0.detail');
        self::assertSame(0, ToolingRequest::count());
        self::assertSame(0, ToolingOffer::count());
    }
}
