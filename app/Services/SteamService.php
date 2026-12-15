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

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SteamService
{
    private ?string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.steam.api_key');
    }

    // hlstats:steam-sync refreshes avatars older than this.
    public const REFRESH_DAYS = 7;

    /**
     * Fetch avatars for up to 100 SteamID64s in ONE GetPlayerSummaries call
     * (the API's batch maximum) and store them in hlstats_SteamProfiles.
     * Returns the number of avatars found.
     *
     * @throws \Illuminate\Http\Client\RequestException on HTTP errors (429 = rate limited)
     */
    public function syncAvatars(array $steamIds64): int
    {
        $steamIds64 = array_slice($steamIds64, 0, 100);
        $players = Http::timeout(10)
            ->get('https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/', [
                'key'      => $this->apiKey,
                'steamids' => implode(',', $steamIds64),
            ])
            ->throw()
            ->json('response.players', []);

        $found = array_column($players, 'avatarmedium', 'steamid');
        $now   = now();
        // '' marks deleted/unknown profiles so the sync does not re-ask for them every run.
        $rows = array_map(fn ($id) => ['steamId64' => $id, 'avatar' => $found[$id] ?? '', 'updated_at' => $now], $steamIds64);
        DB::table('hlstats_SteamProfiles')->upsert($rows, ['steamId64'], ['avatar', 'updated_at']);

        return count($found);
    }

    /**
     * Stored avatar, or a live lookup for players the sync has not reached yet.
     */
    public function getAvatar(string $steamId64): ?string
    {
        $stored = DB::table('hlstats_SteamProfiles')->where('steamId64', $steamId64)->value('avatar');
        if ($stored !== null) {
            return $stored ?: null;
        }

        $url = $this->fetchAvatar($steamId64);
        if ($url) {
            DB::table('hlstats_SteamProfiles')->upsert(
                [['steamId64' => $steamId64, 'avatar' => $url, 'updated_at' => now()]],
                ['steamId64'], ['avatar', 'updated_at']
            );
        }

        return $url;
    }

    private function fetchAvatar(string $steamId64): ?string
    {
        // Try Steam Web API first (requires key)
        if ($this->apiKey) {
            try {
                $response = Http::timeout(5)
                    ->get('https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/', [
                        'key'      => $this->apiKey,
                        'steamids' => $steamId64,
                    ]);
                $players = $response->json('response.players', []);
                if (!empty($players[0]['avatarmedium'])) {
                    return $players[0]['avatarmedium'];
                }
            } catch (\Exception $e) {
                // fall through to public XML
            }
        }

        // Fallback: public Steam profile XML (no key required)
        try {
            $xml = Http::timeout(5)
                ->withHeaders(['User-Agent' => 'HLStatsX/1.0'])
                ->get("https://steamcommunity.com/profiles/{$steamId64}/?xml=1")
                ->body();
            $obj = @simplexml_load_string($xml);
            $url = (string) ($obj->avatarMedium ?? '');
            return $url ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getDisplayName(string $steamId64): ?string
    {
        if (!$this->apiKey) {
            return null;
        }

        return Cache::remember("steam.name.{$steamId64}", 3600, function () use ($steamId64) {
            try {
                $response = Http::timeout(5)
                    ->get('https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/', [
                        'key'      => $this->apiKey,
                        'steamids' => $steamId64,
                    ]);

                $players = $response->json('response.players', []);
                return $players[0]['personaname'] ?? null;
            } catch (\Exception $e) {
                return null;
            }
        });
    }

    /**
     * Avatars stored in hlstats_SteamProfiles, keyed by playerId. Never calls
     * Steam, so ranking lists stay fast; players the sync has not reached
     * yet simply have no avatar.
     */
    public function cachedAvatars(iterable $playerIds): array
    {
        $avatars = [];
        $uniqueIds = DB::table('hlstats_PlayerUniqueIds')
            ->whereIn('playerId', collect($playerIds)->all())
            ->pluck('uniqueId', 'playerId');

        $steamIds = $uniqueIds->map(fn ($uniqueId) => $this->steamId32to64((string) $uniqueId));
        $stored   = DB::table('hlstats_SteamProfiles')
            ->whereIn('steamId64', $steamIds->filter(fn ($id) => ctype_digit($id))->values())
            ->where('avatar', '!=', '')
            ->pluck('avatar', 'steamId64');

        foreach ($steamIds as $playerId => $steamId64) {
            if (isset($stored[$steamId64])) {
                $avatars[$playerId] = $stored[$steamId64];
            }
        }

        return $avatars;
    }

    public function steamId32to64(string $steamId32): string
    {
        // Full format: STEAM_X:Y:Z
        if (preg_match('/^STEAM_\d+:(\d+):(\d+)$/', $steamId32, $m)) {
            return (string) (76561197960265728 + (int)$m[2] * 2 + (int)$m[1]);
        }

        // Short format stored in DB: Y:Z (e.g. "1:933242689")
        if (preg_match('/^(\d+):(\d+)$/', $steamId32, $m)) {
            return (string) (76561197960265728 + (int)$m[2] * 2 + (int)$m[1]);
        }

        return $steamId32;
    }

    /**
     * Normalize a raw uniqueId to STEAM_0:Y:Z display format.
     */
    public function formatSteamId(string $uniqueId): string
    {
        if (preg_match('/^STEAM_\d+:(\d+):(\d+)$/', $uniqueId)) {
            return $uniqueId;
        }
        if (preg_match('/^(\d+):(\d+)$/', $uniqueId)) {
            return 'STEAM_0:' . $uniqueId;
        }
        return $uniqueId;
    }
}
