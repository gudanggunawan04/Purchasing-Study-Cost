<?php

namespace App\Http\Controllers\Tooling;

use App\Domain\Tooling\ToolingTotals;
use App\Http\Requests\ToolingOfferForm;
use App\Models\ToolingOffer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

final class OfferController
{
    public function index(Request $request): View
    {
        $offers = ToolingOffer::where('supplier_id', $request->user()->id)->with('rfq')->latest('id')->paginate(15);

        return view('tooling.inbox', compact('offers'));
    }

    public function show(Request $request, ToolingOffer $offer): View
    {
        $buyer = $request->user()->isBuyer();
        abort_unless($buyer ? $offer->submitted_at !== null : $offer->supplier_id === $request->user()->id, 404);
        $rfq = $offer->rfq;
        $lines = $offer->worksheet($rfq->operations());
        $totals = new ToolingTotals($lines, $rfq->exchange_rate);
        $editable = !$buyer && !$offer->submitted_at;

        return view('tooling.offer', compact('offer', 'rfq', 'lines', 'totals', 'editable'));
    }

    public function updateLogo(Request $request, ToolingOffer $offer): RedirectResponse
    {
        $request->validate([
            'remove_logo' => 'nullable|boolean',
            'logo' => 'required_unless:remove_logo,1|nullable|image|mimes:png,jpg,jpeg|max:512|dimensions:max_width=2000,max_height=2000',
        ]);
        $logo = null;
        if (!$request->boolean('remove_logo')) {
            $file = $request->file('logo');
            $logo = 'data:'.$file->getMimeType().';base64,'.base64_encode($file->get());
        }
        $updated = ToolingOffer::whereKey($offer->id)->whereNull('submitted_at')->update(['logo' => $logo]);
        if (!$updated && $offer->fresh()?->submitted_at) {
            return to_route('rfqs.show', $offer->tooling_request_id)
                ->withErrors(['logo' => 'Penawaran sudah final. Logo terkunci.']);
        }

        return to_route('rfqs.show', $offer->tooling_request_id)->with('success', 'Logo penawaran diperbarui.');
    }

    public function update(ToolingOfferForm $request, ToolingOffer $offer): RedirectResponse|Response
    {
        $input = $request->validated();
        $final = $input['action'] === 'submit';
        $version = (int) $input['revision'];
        $changes = ['lines' => json_encode($input['lines'], JSON_THROW_ON_ERROR),
            'revision' => $version + 1, 'submitted_at' => $final ? now() : null];
        $saved = ToolingOffer::whereKey($offer->id)->where('supplier_id', $request->user()->id)
            ->whereNull('submitted_at')->where('revision', $version)->update($changes);
        if (!$saved) {
            return response()->view('tooling.conflict', compact('offer'), 409);
        }

        return to_route('offers.show', $offer)->with('success', $final
            ? 'Penawaran final terkirim ke Purchasing.' : 'Draf penawaran tersimpan.');
    }
}
