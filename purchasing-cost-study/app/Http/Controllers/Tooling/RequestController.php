<?php

namespace App\Http\Controllers\Tooling;

use App\Domain\Tooling\ToolingTemplate;
use App\Domain\Tooling\ToolingTotals;
use App\Http\Requests\ToolingRequestForm;
use App\Models\ToolingOffer;
use App\Models\ToolingRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class RequestController
{
    public function index(): View
    {
        $requests = ToolingRequest::query()->withCount(['offers', 'offers as received_count' => fn ($q) => $q->whereNotNull('submitted_at')])
            ->latest('id')->paginate(15);

        return view('tooling.requests', ['requests' => $requests, 'stats' => [
            'Total RFQ' => $requests->total(), 'Menunggu penawaran' => ToolingOffer::whereNull('submitted_at')->count(),
            'Penawaran masuk' => ToolingOffer::whereNotNull('submitted_at')->count(),
        ]]);
    }

    public function create(ToolingTemplate $template): View
    {
        return view('tooling.create', ['template' => $template->form(),
            'suppliers' => User::where('role', User::SUPPLIER)->orderBy('name')->get(['id', 'name', 'email'])]);
    }

    public function store(ToolingRequestForm $request): RedirectResponse
    {
        $rfq = DB::transaction(function () use ($request) {
            $rfq = ToolingRequest::create($request->safe()->only(['reference', 'target_date', 'exchange_rate', 'parts'])
                + ['created_by' => $request->user()->id]);
            foreach ($request->validated('suppliers') as $supplier) {
                $rfq->offers()->create(['supplier_id' => $supplier]);
            }

            return $rfq;
        });

        return to_route('rfqs.show', $rfq)->with('success', 'Permintaan sudah tersedia di portal supplier yang dipilih.');
    }

    public function show(ToolingRequest $rfq): View
    {
        $rfq->load('offers.supplier');
        $operations = $rfq->operations();
        $totals = [];
        foreach ($rfq->offers as $offer) {
            if ($offer->submitted_at) {
                $totals[$offer->id] = new ToolingTotals($offer->worksheet($operations), $rfq->exchange_rate);
            }
        }

        return view('tooling.request', compact('rfq', 'totals'));
    }
}
