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

namespace App\Console\Commands;

use App\Services\SteamService;
use Illuminate\Console\Command;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\DB;

class SteamSyncCommand extends Command
{
    protected $signature = 'hlstats:steam-sync
        {--limit=5000 : Max players to sync per run (100 per API call)}
        {--force : Also refresh avatars checked recently}';
    protected $description = 'Sync Steam avatars into hlstats_SteamProfiles (batched, rate-limited)';

    public function __construct(private SteamService $steam)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!config('services.steam.api_key')) {
            $this->warn('STEAM_API_KEY not set: skipping (avatars still load one by one on profile view).');
            return self::SUCCESS;
        }

        // Avatars checked within REFRESH_DAYS are left alone (unless --force).
        $fresh = $this->option('force') ? collect() : DB::table('hlstats_SteamProfiles')
            ->where('updated_at', '>', now()->subDays(SteamService::REFRESH_DAYS))
            ->pluck('steamId64')
            ->flip();

        // Best-ranked players first; bots and non-Steam ids are skipped.
        $ids = DB::table('hlstats_PlayerUniqueIds as u')
            ->join('hlstats_Players as p', 'p.playerId', '=', 'u.playerId')
            ->where('p.hideranking', 0)
            ->orderByDesc('p.skill')
            ->pluck('u.uniqueId')
            ->filter(fn ($id) => preg_match('/^(STEAM_\d+:)?\d+:\d+$/', $id))
            ->map(fn ($id) => $this->steam->steamId32to64($id))
            ->unique()
            ->reject(fn ($id) => $fresh->has($id))
            ->take((int) $this->option('limit'))
            ->values();

        $synced = 0;
        foreach ($ids->chunk(100) as $i => $chunk) {
            // ~1 call/s keeps us far below Steam's 100k calls/day and its burst throttle.
            if ($i > 0) {
                sleep(1);
            }
            try {
                $synced += $this->steam->syncAvatars($chunk->all());
            } catch (RequestException|ConnectionException $e) {
                // 429 = throttled: stop now instead of hammering; the next run picks up the players not stored yet.
                // Never print getMessage(): cURL errors embed the request URL, i.e. the API key.
                $status = $e instanceof RequestException ? $e->response->status() : 'connection';
                $this->error("Steam API error ({$status}), stopping; next run resumes.");
                break;
            }
        }

        $this->info("Stored {$synced} avatars ({$ids->count()} requested).");

        return self::SUCCESS;
    }
}
