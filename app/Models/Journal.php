<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journal extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'issn',
        'description',
        'cover_image',
    ];

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class);
    }
}
