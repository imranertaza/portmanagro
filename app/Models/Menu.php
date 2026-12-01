<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Menu extends Model
{
    public const HEADER_CACHE_KEY = 'layout_main_header_menu_v1';

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::saved(fn () => static::clearHeaderCache());
        static::deleted(fn () => static::clearHeaderCache());
    }

    public static function clearHeaderCache(): void
    {
        Cache::forget(self::HEADER_CACHE_KEY);
        Cache::forget('layout_footer_menus_v1');
        Cache::forget('layout_footer_legal_menu_v1');
    }

    public static function getHeaderMenu(): ?self
    {
        return Cache::remember(self::HEADER_CACHE_KEY, 86400, function () {
            return static::where(function ($q) {
                $q->where('position', 'header')
                    ->orWhere('position', 'Header')
                    ->orWhere('name', 'Main Header');
            })
                ->where('enabled', 1)
                ->with([
                    'menus' => function ($q) {
                        $q->where('enabled', 1)
                            ->with(['page', 'category', 'enabledChildren'])
                            ->orderBy('order')
                            ->orderBy('id');
                    },
                ])
                ->first();
        });
    }

    public function menus()
    {
        return $this->hasMany(MenuItem::class)->whereNull('parent_id')->orderBy('order')->orderBy('id');
    }
}
