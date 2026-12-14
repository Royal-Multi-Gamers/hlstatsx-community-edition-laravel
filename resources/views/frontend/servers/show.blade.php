<x-layouts.app
    :title="($server->name ?? 'Server') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Servers' => route('servers.index'), $server->name => null]"
    :gameNav="$server->game"
    activeTab="servers">

    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'GameServer',
            'name' => $server->name,
            'url' => route('servers.show', $server->serverId),
            'game' => $server->realgame,
            'serverStatus' => ($server->last_event ?? 0) >= now()->subMinutes(5)->timestamp ? 'Online' : 'Offline',
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    </x-slot:head>

@php
    $id = (int) $server->serverId;
    $l = collect($live['servers'])->firstWhere('id', $id) ?? [];
    $online  = $l['online'] ?? $server->is_online;
    $players = (int) ($l['players'] ?? $server->act_players ?? 0);
    $max     = (int) ($l['maxPlayers'] ?? $server->max_players ?? 0);
    $map     = $l['map'] ?? $server->act_map;
    // Live value when the poll payload has this server (hidden servers are not polled), server-rendered value otherwise.
    $onJs = '(server(' . $id . ').online ?? ' . ($online ? 'true' : 'false') . ')';
    $pJs  = '(server(' . $id . ').players ?? ' . $players . ')';
    $mJs  = '(server(' . $id . ').maxPlayers ?? ' . $max . ')';
@endphp

<div x-data="hlxPoll(@js(route('api.live.servers')), 30, @js($live))">

    {{-- Server info header --}}
    <div class="hlx-page-head">
        <div class="hlx-row" style="flex-wrap:nowrap; gap:14px; min-width:0;">
            <x-ui.game-logo :game="$server->realgame" :size="48" />
            <div style="min-width:0;">
                <h1 class="hlx-page-title" style="word-break:break-word;">{{ $server->name }}</h1>
                <div class="hlx-page-subtitle hlx-row" style="gap:6px 12px;">
                    <span class="hlx-mono" title="{{ __('Server Address') }}">{{ $server->full_address }}</span>
                    @if($server->getRelation('game'))
                        <a href="{{ route('game.show', $server->getAttribute('game')) }}" class="hlx-link">{{ $server->getRelation('game')->name }}</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="hlx-row">
            <span @class(['hlx-badge', 'hlx-badge--success' => $online, 'hlx-badge--error' => !$online])
                  :class="{ 'hlx-badge--success': {{ $onJs }}, 'hlx-badge--error': !{{ $onJs }} }" aria-live="polite">
                <span @class(['hlx-status-dot', 'hlx-status-online' => $online, 'hlx-status-offline' => !$online])
                      :class="{ 'hlx-status-online': {{ $onJs }}, 'hlx-status-offline': !{{ $onJs }} }"></span>
                <span x-text="{{ $onJs }} ? @js(__('Online')) : @js(__('Offline'))">{{ $online ? __('Online') : __('Offline') }}</span>
            </span>
            <span class="hlx-spinner" x-show="loading" x-cloak aria-hidden="true"></span>
            <a href="steam://connect/{{ $server->full_address }}" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>{{ __('Join') }}</a>
        </div>
    </div>

    {{-- Key figures --}}
    <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('General Statistics') }}" style="margin-bottom:var(--card-gap);">
        <div class="hlx-stat">
            <span class="hlx-stat__icon"><x-ui.icon name="map" /></span>
            <div style="min-width:0;">
                <div class="hlx-stat__value hlx-truncate" x-text="(server({{ $id }}).map ?? @js($map)) || '—'">{{ $map ?: '—' }}</div>
                <div class="hlx-stat__label">{{ __('Map') }}</div>
            </div>
        </div>
        <div class="hlx-stat">
            <span class="hlx-stat__icon"><x-ui.icon name="users" /></span>
            <div style="flex:1; min-width:0;">
                <div class="hlx-stat__value" x-text="{{ $pJs }} + ' / ' + {{ $mJs }}">{{ $players }} / {{ $max }}</div>
                <div class="hlx-stat__label">{{ __('Players') }}</div>
                <div class="hlx-progress" role="progressbar" aria-label="{{ __('Server load') }}" aria-valuemin="0" aria-valuemax="100" style="margin-top:6px;"
                     aria-valuenow="{{ $max ? min(100, round(100 * $players / $max)) : 0 }}"
                     :aria-valuenow="{{ $mJs }} ? Math.min(100, Math.round(100 * {{ $pJs }} / {{ $mJs }})) : 0">
                    <div class="hlx-progress__bar"
                         style="width: {{ $max ? min(100, round(100 * $players / $max)) : 0 }}%"
                         :style="{ width: ({{ $mJs }} ? Math.min(100, Math.round(100 * {{ $pJs }} / {{ $mJs }})) : 0) + '%' }"></div>
                </div>
            </div>
        </div>
        <div class="hlx-stat">
            <span class="hlx-stat__icon"><x-ui.icon name="crosshair" /></span>
            <div>
                <div class="hlx-stat__value">{{ format_number($server->kills) }}</div>
                <div class="hlx-stat__label">{{ __('Kills') }}</div>
            </div>
        </div>
    </section>

    {{-- Activity chart --}}
    @if(!empty($chartData))
        <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="server-activity">
            <div class="hlx-card__header">
                <h2 id="server-activity" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('24h Activity') }}</h2>
            </div>
            <div class="hlx-card__body">
                <x-charts.activity-chart
                    :canvasId="'serverActivity'"
                    :labels="array_map(fn ($h) => substr((string) $h, 11, 5), $chartLabels)"
                    :data="$chartData"
                    :label="__('Kills')"
                    height="220px"
                />
            </div>
        </section>
    @endif

    {{-- Online players --}}
    <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="server-players">
        <div class="hlx-card__header">
            <h2 id="server-players" class="hlx-card__title"><x-ui.icon name="signal" /> {{ __('Online Players') }} ({{ count($onlinePlayers) }})</h2>
        </div>
        @if($onlinePlayers->isEmpty())
            <div class="hlx-empty">{{ __('Server is empty or offline.') }}</div>
        @else
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">{{ __('Player') }}</th>
                        <th scope="col" class="is-num">{{ __('Kills') }}</th>
                        <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                        <th scope="col" class="is-num">{{ __('Skill') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($onlinePlayers as $i => $lp)
                        <tr>
                            <td data-label="#"><span class="hlx-rank">{{ $i + 1 }}</span></td>
                            <td data-primary><x-ui.player-link :player="(object) $lp" /></td>
                            <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($lp->live_kills ?? 0) }}</td>
                            <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($lp->live_hs ?? 0) }}</td>
                            <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ format_number($lp->skill ?? 0) }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

</div>

</x-layouts.app>
