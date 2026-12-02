<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class Study extends Model
{
    protected $fillable = ['title', 'document', 'version'];

    protected function casts(): array
    {
        return ['document' => 'array', 'version' => 'integer'];
    }
}
