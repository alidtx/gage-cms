<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class GlobalSetting extends Model
{
    protected $attributes = [
        'contact_email' => 'info@gage.com.mv',
        'contact_phone' => '+960 4009 119',
    ];

    protected $fillable = [
        'site_name',
        'contact_email',
        'contact_phone',
        'site_description',
        'site_keywords',
        'author',
        'publisher',
        'facebook_app_id',
        'twitter_site',
        'google_analytics_id',
        'google_tag_manager_id',
    ];

    public function defaultOgImage(): MorphOne
    {
        return $this->morphOne(Media::class, 'fileable')
            ->where('name', 'Default OG Image')->latest('id');
    }

    public function defaultTwitterImage(): MorphOne
    {
        return $this->morphOne(Media::class, 'fileable')
            ->where('name', 'Default Twitter Image')->latest('id');
    }
}
