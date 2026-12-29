<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Issue extends Model
{
    protected $fillable = [
        'journal_id',
        'volume',
        'number',
        'year',
        'title',
        'file_url',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'volume' => 'integer',
            'number' => 'integer',
            'year' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }
}
