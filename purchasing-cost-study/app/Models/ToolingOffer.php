<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ToolingOffer extends Model
{
    protected $fillable = ['supplier_id'];
    protected $casts = ['supplier_id' => 'integer', 'lines' => 'array', 'submitted_at' => 'datetime', 'revision' => 'integer'];

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(ToolingRequest::class, 'tooling_request_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supplier_id');
    }

    public function status(): string
    {
        return $this->submitted_at ? 'Terkirim' : ($this->revision > 0 ? 'Draf' : 'Menunggu');
    }

    public function worksheet(): array
    {
        $lines = [];
        $savedLines = $this->lines ?? [];
        foreach ($this->rfq->operations() as $index => $op) {
            $lines[] = $savedLines[$index] ?? [
                'dies' => $op['dies'] ?? null, 'jig' => $op['jig'] ?? null, 'cf' => $op['cf'] ?? null,
                'tonnage' => $op['tonnage'] ?? null, 'height' => $op['height'] ?? null,
                'category' => $op['category'] ?? null, 'price' => null,
            ];
        }

        return $lines;
    }
}
