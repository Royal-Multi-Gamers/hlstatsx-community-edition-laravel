<?php
/*
 * HLStatsX Community Edition - Laravel Rebase
 * Copyright (C) 2025-2026 Royal-Multi-Gamers
 * Licensed under the GNU General Public License v2.0
 * https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel
 */

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Clan;
use App\Models\Player;
use App\Models\Server;
use App\Services\StatsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Read-only JSON used by the frontend for polling and instant search.
 * Every payload is built from public columns only.
 */
class LiveController extends Controller
{
    public function __construct(private StatsService $stats) {}

    /** Server status, in-game players and recent activity (cached 15–30 s). */
    public function servers(): JsonResponse
    {
        $servers = $this->stats->getLiveServers();

        return response()->json([
            'servers'  => $servers,
            'online'   => array_sum(array_column($servers, 'players')),
            'activity' => $this->stats->getRecentActivity(),
        ]);
    }

    /** Header search suggestions: players, clans and servers. */
    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2 || mb_strlen($q) > 64) {
            return response()->json(['players' => [], 'clans' => [], 'servers' => []]);
        }

        $like = '%' . addcslashes($q, '%_\\') . '%';

        return response()->json(Cache::remember('search_suggest_' . md5(mb_strtolower($q)), 60, fn() => [
            'players' => Player::ranked()->where('lastName', 'like', $like)
                ->orderByDesc('skill')->limit(6)
                ->get(['playerId', 'lastName', 'game', 'flag', 'skill'])
                ->map(fn($p) => ['url' => route('players.show', $p->playerId), 'name' => $p->lastName, 'meta' => $p->game, 'flag' => $p->flag])
                ->all(),
            'clans' => Clan::visible()->where(fn($w) => $w->where('name', 'like', $like)->orWhere('tag', 'like', $like))
                ->limit(4)->get(['clanId', 'name', 'tag', 'game'])
                ->map(fn($c) => ['url' => route('clans.show', $c->clanId), 'name' => $c->name, 'meta' => $c->tag])
                ->all(),
            'servers' => Server::visible()->where('name', 'like', $like)
                ->limit(4)->get(['serverId', 'name', 'game'])
                ->map(fn($s) => ['url' => route('servers.show', $s->serverId), 'name' => $s->name, 'meta' => $s->getAttribute('game')])
                ->all(),
        ]));
    }
}
