<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
        'is_active',
        'title',
        'slug',
        'page_content_id',
        'icon',
        'description',
        'link',
        'entity_id',
        'badge',
        'media_id',
    ];

    protected $attributes = ['is_active' => true];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Service $service): void {
            if (! $service->slug) {
                $base = Str::slug($service->title) ?: 'service';
                $service->slug = $base;
                $suffix = 2;
                while (static::where('entity_id', $service->entity_id)->where('slug', $service->slug)->exists()) {
                    $service->slug = $base.'-'.$suffix++;
                }
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function pageContent(): BelongsTo
    {
        return $this->belongsTo(PageContent::class);
    }

    public function detailPath(): ?string
    {
        $company = str_replace('_', '-', $this->entity?->slug ?? '');
        if (! in_array($company, ['gage-security', 'gage-fire-safety', 'gage-technology'], true)) {
            return null;
        }

        return route('frontend.services.show', ['company' => $company, 'slug' => $this->slug], false);
    }

    public function entity(): BelongsTo
    {
        return $this->belongsTo(Entity::class);
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }
}
