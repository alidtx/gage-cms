<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class UrlRedirect extends Model
{
    use HasFactory;

    protected $fillable = ['source_path', 'destination', 'status_code', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'status_code' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('url-redirects.active'));
        static::deleted(fn () => Cache::forget('url-redirects.active'));
    }
}
