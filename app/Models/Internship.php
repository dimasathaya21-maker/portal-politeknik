<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Internship extends Model
{
    protected $fillable = [
        'partner_id',
        'title',
        'slug',
        'description',
        'requirements',
        'location',
        'quota',
        'deadline',
        'apply_url',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'deadline' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Aturan PRD: lowongan tampil jika is_published aktif,
     * mitra aktif, dan batas daftar belum lewat.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->whereDate('deadline', '>=', Carbon::today()->toDateString())
            ->whereHas('partner', fn (Builder $partnerQuery) => $partnerQuery->where('is_active', true));
    }

    public function getDaysRemainingAttribute(): int
    {
        return max(0, (int) Carbon::today()->diffInDays($this->deadline, false));
    }

    public function getIsClosingSoonAttribute(): bool
    {
        return $this->days_remaining <= 14;
    }

    /**
     * @return array<int, string>
     */
    public function getRequirementsListAttribute(): array
    {
        return array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->requirements) ?: [])
        ));
    }
}
