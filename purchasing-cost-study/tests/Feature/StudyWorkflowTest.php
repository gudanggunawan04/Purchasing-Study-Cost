<?php

namespace Tests\Feature;

use App\Domain\StudyCost\StudyTemplate;
use App\Models\Study;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase;

final class StudyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::create(['name' => 'Purchasing', 'email' => 'buyer@example.test', 'role' => User::BUYER]));
    }

    public function test_example_can_be_opened_previewed_updated_and_printed(): void
    {
        $this->get('/studies')->assertOk();
        $this->post('/studies', ['template' => 'example'])->assertRedirect();
        $study = Study::firstOrFail();
        $this->get(route('studies.edit', $study))->assertOk()->assertSee('Part &amp; operasi', false);
        $payload = ['version' => 1, 'document' => $study->document];
        $this->postJson(route('studies.preview', $study), $payload)->assertOk()
            ->assertJsonPath('part.4.offers.osi.gap', -8480795);
        $payload['document']['notes'] = ['Catatan revisi'];
        $this->putJson(route('studies.update', $study), $payload)->assertOk()->assertJsonPath('version', 2);
        $this->putJson(route('studies.update', $study), $payload)->assertConflict();
        $this->get(route('studies.report', $study))->assertOk()->assertSee('Catatan revisi')
            ->assertSee('Rp 764.807.205')->assertSee('Gang AL18')->assertSee('Common AL18');
    }

    public function test_blank_worksheet_survives_a_round_trip_with_empty_maps(): void
    {
        $this->post('/studies', ['template' => 'blank', 'title' => 'Studi A'])->assertRedirect();
        $study = Study::firstOrFail();
        $this->putJson(route('studies.update', $study), ['version' => 1, 'document' => $study->document])->assertOk();
        $this->get(route('studies.report', $study))->assertOk()->assertSee('Studi A');
        self::assertSame([], $study->fresh()->document['parts'][0]['operations'][0]['prices']);
    }

    public function test_invalid_supplier_references_and_prices_are_rejected(): void
    {
        $doc = (new StudyTemplate())->example();
        $study = Study::create(['title' => $doc['title'], 'document' => $doc]);
        $doc['parts'][0]['award'] = 'tcf';
        $this->putJson(route('studies.update', $study), ['version' => 1, 'document' => $doc])
            ->assertUnprocessable()->assertJsonValidationErrors('document.parts.0.award');
        $doc['parts'][0]['operations'][0]['prices']['gti'] = '12,34';
        $this->postJson(route('studies.preview', $study), ['version' => 1, 'document' => $doc])
            ->assertUnprocessable()->assertJsonValidationErrors('document.parts.0.operations.0.prices.gti');
    }
}
