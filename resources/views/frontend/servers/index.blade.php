<x-layouts.app
    :title="__('Servers') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Servers' => null]"
    :gameNav="$game"
    activeTab="servers">

@php
    $liveById = collect($live['servers'])->keyBy('id');
    $gameOptions = collect($live['servers'])->pluck('game', 'gameCode')->sort();
    $ids = $servers->pluck('serverId')->map(fn ($id) => (int) $id)->values();
@endphp

<div x-data="hlxPoll(@js(route('api.live.servers')), 30, @js($live))">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Servers') }}</h1>
            <p class="hlx-page-subtitle">
                <span x-text="@js($ids).reduce((n, id) => n + (server(id).players || 0), 0)">{{ $servers->sum(fn ($s) => (int) ($liveById[$s->serverId]['players'] ?? $s->act_players)) }}</span>
                {{ __('Players online') }} · {{ $servers->count() }} {{ __('Servers') }}
            </p>
        </div>
        <div class="hlx-row" style="align-items:flex-end;">
            <form method="GET" action="{{ route('servers.index') }}" class="hlx-toolbar" x-data>
                <div class="hlx-toolbar__field">
                    <label class="hlx-label" for="servers-game">{{ __('Game') }}</label>
                    <select id="servers-game" name="game" class="hlx-select" x-on:change="$el.form.requestSubmit()">
                        <option value="">{{ __('All games') }}</option>
                        @foreach($gameOptions as $code => $name)
                            <option value="{{ $code }}" @selected($game === $code)>{{ $name }}</option>
                        @endforeach
                        @if($game && !$gameOptions->has($game))
                            <option value="{{ $game }}" selected>{{ $game }}</option>
                        @endif
                    </select>
                </div>
                <noscript><button type="submit" class="hlx-btn hlx-btn--secondary">{{ __('Search') }}</button></noscript>
            </form>
            <span class="hlx-badge" :class="failed ? 'hlx-badge--error' : 'hlx-badge--success'" aria-live="polite" style="margin-bottom:6px;">
                <span class="hlx-status-dot" :class="failed ? 'hlx-status-offline' : 'hlx-status-online'"></span>
                <span x-text="failed ? @js(__('Live updates paused')) : @js(__('Live'))">{{ __('Live') }}</span>
            </span>
        </div>
    </div>

    @if($servers->isEmpty())
        <div class="hlx-card"><div class="hlx-empty">{{ __('No servers found.') }}</div></div>
    @else
        <div class="hlx-grid hlx-grid--servers">
            @foreach($servers as $server)
                @php
                    $id = (int) $server->serverId;
                    $l = $liveById[$id] ?? [];
                    $online = $l['online'] ?? $server->is_online;
                    $players = (int) ($l['players'] ?? $server->act_players);
                    $max = (int) ($l['maxPlayers'] ?? $server->max_players);
                    $map = $l['map'] ?? $server->act_map;
                    // Live value when the poll payload has this server, server-rendered value otherwise.
                    $onJs = '(server(' . $id . ').online ?? ' . ($online ? 'true' : 'false') . ')';
                    $pJs  = '(server(' . $id . ').players ?? ' . $players . ')';
                    $mJs  = '(server(' . $id . ').maxPlayers ?? ' . $max . ')';
                @endphp
                <article class="hlx-card hlx-server hlx-reveal" aria-labelledby="server-{{ $id }}">
                    <div class="hlx-server__head">
                        <x-ui.game-logo :game="$server->realgame" :size="28" />
                        <div style="min-width:0; flex:1;">
                            <a id="server-{{ $id }}" href="{{ route('servers.show', $id) }}" class="hlx-server__name">{{ $server->name }}</a>
                            <div class="hlx-server__meta"><span>{{ $l['game'] ?? $server->game }}</span></div>
                        </div>
                        <span @class(['hlx-badge', 'hlx-badge--success' => $online, 'hlx-badge--error' => !$online])
                              :class="{ 'hlx-badge--success': {{ $onJs }}, 'hlx-badge--error': !{{ $onJs }} }">
                            <span @class(['hlx-status-dot', 'hlx-status-online' => $online, 'hlx-status-offline' => !$online])
                                  :class="{ 'hlx-status-online': {{ $onJs }}, 'hlx-status-offline': !{{ $onJs }} }"></span>
                            <span x-text="{{ $onJs }} ? @js(__('Online')) : @js(__('Offline'))">{{ $online ? __('Online') : __('Offline') }}</span>
                        </span>
                    </div>

                    <div class="hlx-server__meta">
                        <span class="hlx-mono" title="{{ __('Server Address') }}">{{ $server->full_address }}</span>
                        <span><x-ui.icon name="map" /> <span x-text="(server({{ $id }}).map ?? @js($map)) || '—'">{{ $map ?: '—' }}</span></span>
                        <span><x-ui.icon name="crosshair" /> {{ format_number($server->kills) }} {{ __('kills') }}</span>
                    </div>

                    <div>
                        <div class="hlx-row" style="justify-content:space-between; font-size:var(--font-size-sm); margin-bottom:4px;">
                            <span class="hlx-muted">{{ __('Players') }}</span>
                            <strong class="hlx-num" x-text="{{ $pJs }} + ' / ' + {{ $mJs }}">{{ $players }} / {{ $max }}</strong>
                        </div>
                        <div class="hlx-progress" role="progressbar" aria-label="{{ __('Server load') }}" aria-valuemin="0" aria-valuemax="100"
                             aria-valuenow="{{ $max ? min(100, round(100 * $players / $max)) : 0 }}"
                             :aria-valuenow="{{ $mJs }} ? Math.min(100, Math.round(100 * {{ $pJs }} / {{ $mJs }})) : 0">
                            <div class="hlx-progress__bar"
                                 style="width: {{ $max ? min(100, round(100 * $players / $max)) : 0 }}%"
                                 :style="{ width: ({{ $mJs }} ? Math.min(100, Math.round(100 * {{ $pJs }} / {{ $mJs }})) : 0) + '%' }"></div>
                        </div>
                    </div>

                    <x-layout.live-players :id="$id" />

                    <div class="hlx-row" style="margin-top:auto;">
                        <a href="{{ route('servers.show', $id) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="chart" /> {{ __('Statistics') }}</a>
                        <a href="steam://connect/{{ $server->full_address }}" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>{{ __('Join') }}</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

</div>

</x-layouts.app>
