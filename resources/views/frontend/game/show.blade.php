<x-layouts.app
    :title="$game->name . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), $game->name => null]"
    :gameNav="$game"
    activeTab="servers">

@php
    $fmt = fn ($n) => format_number($n);
    $visibleAwards = collect($dailyAwards ?? [])->filter(fn ($a) => ($a['d_winner_count'] ?? 0) > 0);
@endphp

    <div class="hlx-page-head">
        <div class="hlx-row" style="flex-wrap:nowrap; gap:14px; min-width:0;">
            <x-ui.game-logo :game="$game->realgame ?? $game->code" :size="48" />
            <div style="min-width:0;">
                <h1 class="hlx-page-title">{{ $game->name }}</h1>
                <p class="hlx-page-subtitle">
                    {{ __('Tracking') }} <strong>{{ $totalPlayers }}</strong> {{ __('players') }}
                    {{ __('with') }} <strong>{{ format_number($totalKills) }}</strong> {{ __('kills') }}
                    {{ __('on') }} <strong>{{ $servers->count() }}</strong> {{ __('servers') }}
                </p>
            </div>
        </div>
        <div class="hlx-row">
            <a href="{{ route('players.index', ['game' => $game->code]) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="trophy" /> {{ __('Players') }}</a>
            <a href="{{ route('clans.index', ['game' => $game->code]) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="shield" /> {{ __('Clans') }}</a>
        </div>
    </div>

    {{-- Key figures --}}
    <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('General Statistics') }}" style="margin-bottom:var(--card-gap);">
        @foreach([
            ['icon' => 'signal',    'value' => $totalPlayers,     'label' => __('Players online')],
            ['icon' => 'crosshair', 'value' => $totalKills,       'label' => __('Total kills')],
            ['icon' => 'server',    'value' => $servers->count(), 'label' => __('Servers')],
        ] as $stat)
            <div class="hlx-stat hlx-reveal">
                <span class="hlx-stat__icon"><x-ui.icon :name="$stat['icon']" /></span>
                <div>
                    <div class="hlx-stat__value" x-data="hlxCount({{ (int) $stat['value'] }})">{{ $fmt($stat['value']) }}</div>
                    <div class="hlx-stat__label">{{ $stat['label'] }}</div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- World Map --}}
    @if($mapMarkers->isNotEmpty())
        <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="game-map">
            <div class="hlx-card__header">
                <h2 id="game-map" class="hlx-card__title"><x-ui.icon name="globe" /> {{ __('Server Locations') }}</h2>
                <span class="hlx-row hlx-muted" style="font-size:var(--font-size-xs);">
                    <span class="hlx-map-dot hlx-map-dot--player" aria-hidden="true"></span> {{ __('Players') }}
                    <span class="hlx-map-dot" style="background:var(--status-online);" aria-hidden="true"></span> {{ __('Servers') }}
                </span>
            </div>
            <x-maps.world-map :markers="$mapMarkers->toArray()" :playerMarkers="$playerMarkers->toArray()" :tileUrl="$tileUrl" height="340px" />
        </section>
    @endif

    {{-- Participating servers --}}
    <h2 class="hlx-section-title" style="margin:0 0 var(--card-gap);">{{ __('Participating Servers') }}</h2>
    @forelse($servers as $row)
        @php
            $server = $row['server'];
            $online = $server->last_event >= now()->subMinutes(5)->timestamp;
            $connectAddr = !empty($server->publicaddress) ? $server->publicaddress : $server->address . ':' . $server->port;
            $stamp = $server->map_started == 0 ? 0 : max(0, time() - $server->map_started);
            $played = sprintf('%02d:%02d:%02d', floor($stamp / 3600), floor(($stamp % 3600) / 60), $stamp % 60);
            $max = (int) $server->max_players;
        @endphp
        <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="game-server-{{ $server->serverId }}">
            <div class="hlx-card__header">
                <h3 id="game-server-{{ $server->serverId }}" class="hlx-card__title" style="min-width:0;">
                    <x-ui.game-logo :game="$game->realgame ?? $game->code" :size="20" />
                    <a href="{{ route('servers.show', $server->serverId) }}" class="hlx-link" style="word-break:break-word;">{{ $server->name }}</a>
                    <span @class(['hlx-status-dot', 'hlx-status-online' => $online, 'hlx-status-offline' => !$online])
                          data-tooltip="{{ $online ? __('Online') : __('Offline') }}" role="img" aria-label="{{ $online ? __('Online') : __('Offline') }}"></span>
                </h3>
                <div class="hlx-row">
                    <span class="hlx-mono hlx-muted" style="font-size:var(--font-size-sm);">{{ $server->full_address }}</span>
                    <a href="steam://connect/{{ $connectAddr }}" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>{{ __('Join') }}</a>
                </div>
            </div>

            <div class="hlx-card__body hlx-stack">
                <dl class="hlx-grid hlx-grid--stats" style="margin:0; --card-gap:10px;">
                    @foreach([
                        __('Map')       => $server->act_map ?? '—',
                        __('Played')    => $played,
                        __('Players')   => $server->act_players . '/' . $max,
                        __('Kills')     => format_number($server->kills),
                        __('Headshots') => format_number($server->headshots),
                        __('HS:K')      => $server->kills > 0 ? sprintf('%.4f', $server->headshots / $server->kills) : '0.0000',
                    ] as $label => $value)
                        <div class="hlx-surface-alt" style="padding:8px 12px; border-radius:var(--border-radius-md); min-width:0;">
                            <dt class="hlx-stat__label">{{ $label }}</dt>
                            <dd class="hlx-num hlx-truncate" style="margin:0; color:var(--text-heading); font-weight:var(--font-weight-bold);">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>

                @if($max > 0)
                    <div class="hlx-progress" role="progressbar" aria-label="{{ __('Server load') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ min(100, round(100 * $server->act_players / $max)) }}">
                        <div class="hlx-progress__bar" style="width: {{ min(100, round(100 * $server->act_players / $max)) }}%"></div>
                    </div>
                @endif

                {{-- Activity chart for this server --}}
                @if(!empty($row['chart']['kills']))
                    <div>
                        <h4 class="hlx-stat__label" style="margin:0 0 6px;">{{ __('24h Activity') }}</h4>
                        <x-charts.activity-chart
                            :canvasId="'chart_' . $server->serverId"
                            :labels="array_map(fn ($h) => substr((string) $h, 11, 5), $row['chart']['labels'])"
                            :data="$row['chart']['kills']"
                            :label="__('Kills')"
                            height="160px"
                        />
                    </div>
                @endif
            </div>

            {{-- Online players --}}
            <div class="hlx-card__header" style="border-top:1px solid var(--border);">
                <h4 class="hlx-card__title" style="font-size:var(--font-size-base);"><x-ui.icon name="signal" /> {{ __('Online Players') }}</h4>
            </div>
            @if($row['players']->isEmpty())
                <div class="hlx-empty">{{ __('No players online.') }}</div>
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
                        @foreach($row['players'] as $i => $lp)
                            <tr>
                                <td data-label="#"><span class="hlx-rank">{{ $i + 1 }}</span></td>
                                <td data-primary><x-ui.player-link :player="(object) $lp" /></td>
                                <td data-label="{{ __('Kills') }}" class="is-num">{{ $lp->live_kills ?? 0 }}</td>
                                <td data-label="{{ __('Headshots') }}" class="is-num">{{ $lp->live_hs ?? 0 }}</td>
                                <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ $lp->skill }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>
    @empty
        <div class="hlx-card" style="margin-bottom:var(--card-gap);"><div class="hlx-empty">{{ __('No servers found.') }}</div></div>
    @endforelse

    {{-- Daily Awards --}}
    @if($visibleAwards->isNotEmpty())
        <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="game-awards">
            <div class="hlx-card__header">
                <h2 id="game-awards" class="hlx-card__title"><x-ui.icon name="star" /> {{ __('Daily Awards') }}</h2>
                <span class="hlx-muted" style="font-size:var(--font-size-sm);">{{ now()->locale(app()->getLocale())->translatedFormat('l d F') }}</span>
            </div>
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Award') }}</th>
                        <th scope="col">{{ __('Player') }}</th>
                        <th scope="col" class="is-num">{{ __('Count') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($visibleAwards as $award)
                        <tr>
                            <td data-primary class="is-wrap">{{ $award['name'] ?? '—' }}</td>
                            <td data-label="{{ __('Player') }}">
                                @if(!empty($award['daily_winner']))
                                    <x-ui.player-link :player="(object) $award['daily_winner']" />
                                @else
                                    <span class="hlx-muted">—</span>
                                @endif
                            </td>
                            <td data-label="{{ __('Count') }}" class="is-num">{{ $award['d_winner_count'] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @endif

</x-layouts.app>
