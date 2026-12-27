<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class PageContent extends Model
{
    use HasFactory, SoftDeletes;

    public const COMPANY_PAGES = [
        'security' => 'gage_security',
        'fire-safety' => 'gage_fire_safety',
        'technology' => 'gage_technology',
        'training' => 'gage_training_instruction',
    ];

    protected $fillable = ['page', 'name', 'content', 'meta', 'media_id', 'is_active', 'is_featured', 'sort_order'];

    protected function casts(): array
    {
        return ['content' => 'array', 'meta' => 'array', 'is_active' => 'boolean', 'is_featured' => 'boolean', 'sort_order' => 'integer'];
    }

    public function industry(): HasOne
    {
        return $this->hasOne(Industry::class);
    }

    public function solution(): HasOne
    {
        return $this->hasOne(Solution::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}
