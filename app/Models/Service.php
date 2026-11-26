<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $table = 'services';

    protected $fillable = [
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

    protected $casts = [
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
