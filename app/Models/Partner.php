<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sector',
        'logo_path',
        'website',
        'address',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function internships(): HasMany
    {
        return $this->hasMany(Internship::class);
    }

    public function activeInternships(): HasMany
    {
        return $this->hasMany(Internship::class)->active();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getWebsiteDisplayAttribute(): ?string
    {
        if (! $this->website) {
            return null;
        }

        return preg_replace('#^https?://#', '', rtrim($this->website, '/'));
    }
}
