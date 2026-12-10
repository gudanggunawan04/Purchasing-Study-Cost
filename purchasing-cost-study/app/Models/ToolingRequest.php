<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class ToolingRequest extends Model
{
    protected $fillable = ['reference', 'exchange_rate', 'target_date', 'parts', 'created_by'];
    protected $casts = ['parts' => 'array', 'target_date' => 'date'];

    public function offers(): HasMany
    {
        return $this->hasMany(ToolingOffer::class);
    }

    public function operations(): array
    {
        return array_merge(...array_column($this->parts, 'operations'));
    }
}
