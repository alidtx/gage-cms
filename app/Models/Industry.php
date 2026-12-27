<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Industry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'slug'];

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereHas('pageContent', fn (Builder $page) => $page->where('is_active', true));
    }

    public function detailPath(): string
    {
        return route('frontend.industries.show', $this->slug, false);
    }

    public function pageContent(): BelongsTo
    {
        return $this->belongsTo(PageContent::class);
    }

    public function ensurePage(): PageContent
    {
        if ($this->pageContent) {
            return $this->pageContent;
        }

        $page = PageContent::create([
            'name' => $this->title,
            'page' => 'industry_'.$this->id.'_'.Str::lower(Str::random(8)),
            'is_active' => false,
            'content' => [
                'hero' => ['title_line_1' => $this->title, 'badge' => ['text' => 'INDUSTRIES']],
                'sections' => config('solutions.template.sections'),
            ],
            'meta' => [],
        ]);
        $this->pageContent()->associate($page);
        $this->save();

        return $page;
    }
}
