<?php
/*
 * HLStatsX Community Edition - Laravel Rebase
 * A modern Laravel 13 rewrite of the HLStatsX:CE web frontend, preserving the original MySQL schema.
 *
 * A long lineage of open-source stats for Half-Life & Source engine games:
 *   HLstats (Simon Garner, 2001) -> HLstatsX (Tobias Oetzel, 2005)
 *   -> HLstatsX:CE (Nicholas Hastings, 2008) -> This rebase (Royal-Multi-Gamers, 2026)
 *
 * Perl daemon sourced from SnipeZilla/HLSTATS-2.
 *
 * Copyright (C) 2025-2026 Royal-Multi-Gamers
 * Licensed under the GNU General Public License v2.0
 * https://www.gnu.org/licenses/gpl-2.0.html
 *
 * https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Option extends Model
{
    protected $table = 'hlstats_Options';
    protected $primaryKey = 'keyname';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['keyname', 'value'];

    /** Shared cache key: every page reads options, so they are kept out of the DB round-trip. */
    public const CACHE_KEY = 'hlstats_options';

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    /** In-process cache — populated with a single SELECT * on first access. */
    private static array $_cache = [];
    private static bool  $_loaded = false;

    public static function get(string $key, mixed $default = null): mixed
    {
        if (!self::$_loaded) {
            // shortcut: writes made outside Eloquent (daemon, raw DB::table) show up after the 10 min TTL.
            self::$_cache  = Cache::remember(self::CACHE_KEY, 600, fn () => static::all()->pluck('value', 'keyname')->all());
            self::$_loaded = true;
        }

        return self::$_cache[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['keyname' => $key], ['value' => $value]);
        self::$_cache[$key] = $value;
    }

    /** Force a reload on next get() — useful in tests or after bulk imports. */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::$_loaded = false;
        self::$_cache  = [];
    }
}
