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

    public function worksheet(array $operations): array
    {
        $lines = [];
        $saved = $this->lines ?? [];
        foreach ($operations as $index => $operation) {
            $response = $saved[$index] ?? [];
            // Final offers from the earlier form retain their agreed specifications.
            $line = $this->submitted_at ? array_replace($operation, $response) : $operation;
            $line['price'] = $response['price'] ?? null;
            $lines[] = $line;
        }

        return $lines;
    }
}
