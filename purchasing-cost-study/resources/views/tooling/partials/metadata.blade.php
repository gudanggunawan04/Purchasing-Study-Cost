<dl class="metadata">
    <div><dt>Kurs per 1 CNY</dt><dd>Rp {{ \App\Domain\Tooling\ToolingTotals::display($rfq->exchange_rate) }}</dd></div>
    <div><dt>Target respons</dt><dd>{{ $rfq->target_date?->format('d/m/Y') ?? '—' }}</dd></div>
    <div><dt>Lingkup pekerjaan</dt><dd>{{ count($rfq->parts) }} part · {{ count($rfq->operations()) }} operasi</dd></div>
</dl>
