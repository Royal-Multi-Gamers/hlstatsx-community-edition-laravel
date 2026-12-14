<?php
/*
 * HLStatsX Community Edition - Laravel Rebase
 * Copyright (C) 2025-2026 Royal-Multi-Gamers
 * Licensed under the GNU General Public License v2.0
 * https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel
 */

if (! function_exists('format_number')) {
    /**
     * number_format() with the current locale's separators. The intl extension
     * is not required on the hosts this runs on, so Number::format() is not an option.
     */
    function format_number(int|float|string|null $value, int $decimals = 0): string
    {
        // [decimal, thousands]; unlisted locales fall back to English.
        $separators = match (app()->getLocale()) {
            'fr', 'ru', 'pl', 'cs', 'sk', 'uk', 'sv', 'fi', 'no', 'hu', 'bg', 'lt', 'lv', 'et' => [',', "\u{202F}"],
            'de', 'es', 'it', 'pt', 'nl', 'da', 'tr', 'el', 'hr', 'sl', 'ro' => [',', '.'],
            default => ['.', ','],
        };

        return number_format((float) $value, $decimals, ...$separators);
    }
}

if (! function_exists('format_duration')) {
    /**
     * Seconds -> short localized play time ("1 h 55 min", "40 j 2 h"); days are the largest unit.
     */
    function format_duration(int|float|string|null $seconds): string
    {
        return \Carbon\CarbonInterval::seconds((int) $seconds)->cascade()
            ->forHumans(['short' => true, 'parts' => 2, 'skip' => ['year', 'month', 'week']]);
    }
}
