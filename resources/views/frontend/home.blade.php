<x-layouts.app :title="config('services.hlstats.site_name')">

@php
    $fmt = fn ($n) => format_number($n);
    $hours = fn ($seconds) => $fmt(round(((int) $seconds) / 3600));
    $activityLabels = [
        'connect'    => __('joined'),
        'disconnect' => __('left'),
        'kill'       => __('killed'),
    ];
@endphp

<div x-data="hlxPoll(@js(route('api.live.servers')), 30, @js($live))">

    {{-- Page heading --}}
    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ config('services.hlstats.site_name') }}</h1>
            <p class="hlx-page-subtitle">{{ __('Live statistics for our game servers.') }}</p>
        </div>
        <span class="hlx-badge" :class="failed ? 'hlx-badge--error' : 'hlx-badge--success'" aria-live="polite">
            <span class="hlx-status-dot" :class="failed ? 'hlx-status-offline' : 'hlx-status-online'"></span>
            <span x-text="failed ? @js(__('Live updates paused')) : @js(__('Live'))">{{ __('Live') }}</span>
        </span>
    </div>

    {{-- Key figures --}}
    <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('General Statistics') }}" style="margin-bottom:var(--card-gap);">
        @foreach([
            ['icon' => 'users',     'value' => $globalStats['players'], 'label' => __('Ranked players'), 'url' => null],
            ['icon' => 'shield',    'value' => $globalStats['clans'],   'label' => __('Clans'),          'url' => null],
            ['icon' => 'gamepad',   'value' => $globalStats['games'],   'label' => __('Games'),          'url' => null],
            ['icon' => 'server',    'value' => $globalStats['servers'], 'label' => __('Servers'),        'url' => route('servers.index')],
            ['icon' => 'crosshair', 'value' => $globalStats['kills'],   'label' => __('Total kills'),    'url' => null],
        ] as $stat)
            <div class="hlx-stat hlx-reveal">
                <span class="hlx-stat__icon"><x-ui.icon :name="$stat['icon']" /></span>
                <div>
                    <div class="hlx-stat__value" x-data="hlxCount({{ (int) $stat['value'] }})">{{ $fmt($stat['value']) }}</div>
                    <div class="hlx-stat__label">
                        @if($stat['url'])<a href="{{ $stat['url'] }}" class="hlx-link">{{ $stat['label'] }}</a>@else{{ $stat['label'] }}@endif
                    </div>
                </div>
            </div>
        @endforeach
        <div class="hlx-stat hlx-reveal">
            <span class="hlx-stat__icon"><x-ui.icon name="signal" /></span>
            <div>
                <div class="hlx-stat__value" x-text="data.online">{{ $live['online'] }}</div>
                <div class="hlx-stat__label">{{ __('Players online') }}</div>
                @if($globalStats['lastKill'])
                    <div class="hlx-stat__hint">{{ __('Last Kill') }} {{ \Carbon\Carbon::parse($globalStats['lastKill'])->diffForHumans() }}</div>
                @endif
            </div>
        </div>
    </section>

    <div class="hlx-grid hlx-grid--main-aside" style="margin-bottom:var(--card-gap);">

        {{-- Servers (live) --}}
        <section class="hlx-card" aria-labelledby="home-servers">
            <div class="hlx-card__header">
                <h2 id="home-servers" class="hlx-card__title"><x-ui.icon name="server" /> {{ __('Servers') }}</h2>
                <a href="{{ route('servers.index') }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm">{{ __('All servers') }}</a>
            </div>
            <div class="hlx-grid hlx-grid--cards" style="padding:var(--card-padding); --card-gap:12px;">
                @forelse($live['servers'] as $server)
                    @php $id = $server['id']; @endphp
                    <article class="hlx-card hlx-server hlx-server--nested">
                        <div class="hlx-server__head">
                            <x-ui.game-logo :game="$server['realgame']" :size="22" />
                            <div style="min-width:0; flex:1;">
                                <a href="{{ route('servers.show', $id) }}" class="hlx-server__name">{{ $server['name'] }}</a>
                                <div class="hlx-server__meta"><span>{{ $server['game'] }}</span></div>
                            </div>
                            {{-- object syntax so Alpine removes the server-rendered class when the live state flips --}}
                            <span :class="{ 'hlx-status-online': server({{ $id }}).online, 'hlx-status-offline': !server({{ $id }}).online }"
                                  @class(['hlx-status-dot', 'hlx-status-online' => $server['online'], 'hlx-status-offline' => !$server['online']])
                                  :data-tooltip="server({{ $id }}).online ? @js(__('Online')) : @js(__('Offline'))"
                                  data-tooltip="{{ $server['online'] ? __('Online') : __('Offline') }}"></span>
                        </div>

                        <div class="hlx-server__meta">
                            <span class="hlx-mono" title="{{ __('Server Address') }}">{{ $server['address'] }}</span>
                            <span><x-ui.icon name="map" /> <span x-text="server({{ $id }}).map || '—'">{{ $server['map'] ?: '—' }}</span></span>
                        </div>

                        <div>
                            <div class="hlx-row" style="justify-content:space-between; font-size:var(--font-size-sm); margin-bottom:4px;">
                                <span class="hlx-muted">{{ __('Players') }}</span>
                                <strong class="hlx-num" x-text="server({{ $id }}).players + (server({{ $id }}).maxPlayers ? ' / ' + server({{ $id }}).maxPlayers : '')">
                                    {{ $server['players'] }}{{ $server['maxPlayers'] ? ' / ' . $server['maxPlayers'] : '' }}
                                </strong>
                            </div>
                            <div class="hlx-progress" role="progressbar" aria-label="{{ __('Server load') }}" aria-valuemin="0" aria-valuemax="100"
                                 x-show="server({{ $id }}).maxPlayers" @if(!$server['maxPlayers']) x-cloak @endif
                                 :aria-valuenow="server({{ $id }}).maxPlayers ? Math.round(100 * server({{ $id }}).players / server({{ $id }}).maxPlayers) : 0">
                                <div class="hlx-progress__bar"
                                     style="width: {{ $server['maxPlayers'] ? min(100, round(100 * $server['players'] / $server['maxPlayers'])) : 0 }}%"
                                     :style="{ width: (server({{ $id }}).maxPlayers ? Math.min(100, Math.round(100 * server({{ $id }}).players / server({{ $id }}).maxPlayers)) : 0) + '%' }"></div>
                            </div>
                        </div>

                        <div class="hlx-row" style="margin-top:auto;">
                            <a href="{{ route('servers.show', $id) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="chart" /> {{ __('Statistics') }}</a>
                            <a href="steam://connect/{{ $server['address'] }}" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>{{ __('Join') }}</a>
                        </div>
                    </article>
                @empty
                    <div class="hlx-empty">{{ __('No servers configured.') }}</div>
                @endforelse
            </div>
        </section>

        {{-- Recent activity (live) --}}
        <section class="hlx-card" aria-labelledby="home-activity">
            <div class="hlx-card__header">
                <h2 id="home-activity" class="hlx-card__title"><x-ui.icon name="activity" /> {{ __('Recent activity') }}</h2>
                <span class="hlx-spinner" x-show="loading" x-cloak aria-hidden="true"></span>
            </div>
            <ul class="hlx-list" aria-live="off">
                <template x-for="(event, i) in data.activity" :key="i + event.time + event.type">
                    <li class="hlx-list__item">
                        <span class="hlx-stat__icon" style="width:30px; height:30px;"
                              :style="event.type === 'kill' ? 'color: var(--status-error)' : (event.type === 'connect' ? 'color: var(--status-success)' : 'color: var(--text-muted)')">
                            <x-ui.icon name="crosshair" x-show="event.type === 'kill'" />
                            <x-ui.icon name="login" x-show="event.type !== 'kill'" />
                        </span>
                        <div class="hlx-list__main">
                            <div class="hlx-list__title">
                                <a :href="'{{ url('players') }}/' + event.playerId" class="hlx-link" x-text="event.player"></a>
                                <span class="hlx-muted" x-text="@js($activityLabels)[event.type]"></span>
                                <template x-if="event.type === 'kill'">
                                    <a :href="'{{ url('players') }}/' + event.targetId" class="hlx-link" x-text="event.target"></a>
                                </template>
                            </div>
                            <div class="hlx-list__meta">
                                <span x-text="(event.time || '').slice(11, 16)"></span>
                                <template x-if="event.weapon"><span x-text="' · ' + event.weapon + (event.headshot ? ' (HS)' : '')"></span></template>
                                <template x-if="event.server"><span x-text="' · ' + event.server"></span></template>
                            </div>
                        </div>
                    </li>
                </template>
                <template x-if="!data.activity || !data.activity.length">
                    <li class="hlx-empty">{{ __('No recent activity.') }}</li>
                </template>
            </ul>
        </section>
    </div>

</div>

{{-- Trends --}}
@if(count($trend['labels']) > 1)
    <div class="hlx-grid hlx-grid--3" style="margin-bottom:var(--card-gap);">
        <section class="hlx-card hlx-span-2" aria-labelledby="home-trend-online">
            <div class="hlx-card__header">
                <h2 id="home-trend-online" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('Server activity') }}</h2>
                <span class="hlx-muted" style="font-size:var(--font-size-sm);">{{ __('Last :hours hours', ['hours' => 72]) }}</span>
            </div>
            <div class="hlx-card__body">
                <div class="hlx-chart" style="height:240px;"
                     x-data="hlxChart(@js([
                        'type' => 'line',
                        'labels' => $trend['labels'],
                        'series' => [
                            ['label' => __('Players online'), 'data' => $trend['online'], 'color' => '--chart-line'],
                            ['label' => __('Kills per hour'), 'data' => $trend['kills'], 'color' => '--chart-line-2', 'type' => 'bar', 'axis' => 'y2', 'fill' => false],
                        ],
                        'secondAxis' => true,
                     ]))">
                    <canvas x-ref="canvas" role="img" aria-label="{{ __('Server activity') }}"></canvas>
                </div>
            </div>
        </section>

        <section class="hlx-card" aria-labelledby="home-by-game">
            <div class="hlx-card__header">
                <h2 id="home-by-game" class="hlx-card__title"><x-ui.icon name="gamepad" /> {{ __('Players by game') }}</h2>
            </div>
            <div class="hlx-card__body">
                <div class="hlx-chart" style="height:240px;"
                     x-data="hlxChart(@js([
                        'type' => 'doughnut',
                        'labels' => array_column($trend['byGame'], 'name'),
                        'series' => [['label' => __('Players'), 'data' => array_column($trend['byGame'], 'players')]],
                        'legend' => false,
                     ]))">
                    <canvas x-ref="canvas" role="img" aria-label="{{ __('Players by game') }}"></canvas>
                </div>
            </div>
        </section>

        <section class="hlx-card hlx-span-full" aria-labelledby="home-trend-players">
            <div class="hlx-card__header">
                <h2 id="home-trend-players" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Registered players') }}</h2>
            </div>
            <div class="hlx-card__body">
                <div class="hlx-chart" style="height:180px;"
                     x-data="hlxChart(@js([
                        'type' => 'line',
                        'labels' => $trend['labels'],
                        'series' => [['label' => __('Players'), 'data' => $trend['players'], 'color' => '--accent-secondary']],
                        'beginAtZero' => false,
                     ]))">
                    <canvas x-ref="canvas" role="img" aria-label="{{ __('Registered players') }}"></canvas>
                </div>
            </div>
        </section>
    </div>
@endif

<div class="hlx-grid hlx-grid--main-aside" style="margin-bottom:var(--card-gap);">
    {{-- Top players --}}
    <section class="hlx-card" aria-labelledby="home-top">
        <div class="hlx-card__header">
            <h2 id="home-top" class="hlx-card__title"><x-ui.icon name="trophy" /> {{ __('Top players') }}</h2>
            <a href="{{ route('players.index', array_filter(['game' => $games->first()['game']->code ?? null])) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm">{{ __('Full ranking') }}</a>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col">{{ __('Game') }}</th>
                    <th scope="col" class="is-num">{{ __('Skill') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('K/D') }}</th>
                    <th scope="col" class="is-num">{{ __('Time') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topPlayers as $i => $p)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . ($i + 1) => $i < 3])>{{ $i + 1 }}</span></td>
                        <td data-primary>
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                @if(!empty($avatars[$p->playerId]))
                                    <img src="{{ $avatars[$p->playerId] }}" alt="" class="hlx-avatar" width="32" height="32" loading="lazy">
                                @else
                                    <span class="hlx-avatar" aria-hidden="true">@if(preg_match('/[\p{L}\p{N}]/u', (string) $p->lastName, $initial)){{ mb_strtoupper($initial[0]) }}@else<x-ui.icon name="user" size="14" />@endif</span>
                                @endif
                                <x-ui.flag :code="$p->flag ?? ''" />
                                <a href="{{ route('players.show', $p->playerId) }}" class="hlx-link hlx-truncate" style="max-width:220px;">{{ $p->lastName }}</a>
                            </span>
                        </td>
                        <td data-label="{{ __('Game') }}"><span class="hlx-badge">{{ $gameNames[$p->game] ?? $p->game }}</span></td>
                        <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ $fmt($p->skill) }}</strong></td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ $fmt($p->kills) }}</td>
                        <td data-label="{{ __('K/D') }}" class="is-num">{{ format_number($p->deaths > 0 ? $p->kills / $p->deaths : $p->kills, 2) }}</td>
                        <td data-label="{{ __('Time') }}" class="is-num">{{ $hours($p->connection_time) }} h</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="hlx-empty">{{ __('No players yet.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- Games --}}
    <section class="hlx-card" aria-labelledby="home-games">
        <div class="hlx-card__header">
            <h2 id="home-games" class="hlx-card__title"><x-ui.icon name="gamepad" /> {{ __('Games') }}</h2>
        </div>
        <ul class="hlx-list">
            @forelse($games as $row)
                @php $game = $row['game']; @endphp
                <li class="hlx-list__item" style="align-items:flex-start;">
                    <x-ui.game-logo :game="$game->realgame ?? $game->code" :size="22" />
                    <div class="hlx-list__main">
                        <a href="{{ route('game.show', $game->code) }}" class="hlx-link" style="font-weight:var(--font-weight-bold);">{{ $game->name }}</a>
                        <div class="hlx-list__meta" style="display:flex; flex-wrap:wrap; gap:4px 12px; margin-top:2px;">
                            <span>{{ $row['connectedPlayers'] }}/{{ $row['maxPlayers'] }} {{ __('online') }}</span>
                            @if($row['topPlayer'])
                                <span><x-ui.icon name="trophy" /> <a href="{{ route('players.show', $row['topPlayer']->playerId) }}" class="hlx-link">{{ $row['topPlayer']->lastName }}</a></span>
                            @endif
                            @if($row['topClan'])
                                <span><x-ui.icon name="shield" /> <a href="{{ route('clans.show', $row['topClan']->clanId) }}" class="hlx-link">{{ $row['topClan']->name }}</a></span>
                            @endif
                        </div>
                        <div class="hlx-row" style="margin-top:6px;">
                            <a href="{{ route('players.index', ['game' => $game->code]) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm">{{ __('Players') }}</a>
                            <a href="{{ route('clans.index', ['game' => $game->code]) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm">{{ __('Clans') }}</a>
                        </div>
                    </div>
                </li>
            @empty
                <li class="hlx-empty">{{ __('No games configured.') }}</li>
            @endforelse
        </ul>
    </section>
</div>

{{-- World Map --}}
@if(!empty($serverMarkers) || !empty($playerMarkers))
    <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="home-map">
        <div class="hlx-card__header">
            <h2 id="home-map" class="hlx-card__title"><x-ui.icon name="globe" /> {{ __('World Map') }}</h2>
            <span class="hlx-row hlx-muted" style="font-size:var(--font-size-xs);">
                <span class="hlx-map-dot hlx-map-dot--player" aria-hidden="true"></span> {{ __('Player (top 500)') }}
                <span class="hlx-map-dot" style="background:var(--status-online);" aria-hidden="true"></span> {{ __('Servers') }}
            </span>
        </div>
        <x-maps.world-map containerId="homeMap" :markers="$serverMarkers" :playerMarkers="$playerMarkers" :tileUrl="$tileUrl" height="380px" />
    </section>
@endif

{{-- Voice servers --}}
@if(count($voiceServers) > 0)
    <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="home-voice">
        <div class="hlx-card__header">
            <h2 id="home-voice" class="hlx-card__title"><x-ui.icon name="chat" /> {{ __('Voice Server') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Server Name') }}</th>
                    <th scope="col">{{ __('Server Address') }}</th>
                    <th scope="col">{{ __('Password') }}</th>
                    <th scope="col">{{ __('Channels') }}</th>
                    <th scope="col">{{ __('Slots used') }}</th>
                    <th scope="col">{{ __('Notes') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($voiceServers as $vs)
                    @php
                        $typeLabel = match ((int) $vs->serverType) { 0 => 'TeamSpeak', 1 => 'Steam', 2 => 'Discord', default => '' };
                        if ($vs->inviteUrl) {
                            $addrUrl = $vs->inviteUrl; $addrText = $vs->displayAddr ?? $vs->addr; $external = true;
                        } elseif ((int) $vs->serverType === 0) {
                            $addrUrl = 'ts3server://' . $vs->addr . '?port=' . (int) $vs->UDPPort . (!empty($vs->password) ? '&password=' . urlencode($vs->password) : '');
                            $addrText = $vs->displayAddr ?? $vs->addr . ':' . $vs->UDPPort; $external = false;
                        } elseif ((int) $vs->serverType === 1) {
                            $addrUrl = ctype_digit((string) $vs->addr) ? 'https://steamcommunity.com/gid/' . $vs->addr : 'https://steamcommunity.com/groups/' . rawurlencode($vs->addr);
                            $addrText = $vs->displayAddr ?? $vs->addr; $external = true;
                        } else {
                            $addrUrl = null; $addrText = null; $external = false;
                        }
                        $detailRoute = match ((int) $vs->serverType) {
                            0 => route('voicecomm.teamspeak', $vs->serverId),
                            1 => route('voicecomm.steam', $vs->serverId),
                            2 => route('voicecomm.discord', $vs->serverId),
                            default => null,
                        };
                    @endphp
                    <tr>
                        <td data-primary>
                            @if($typeLabel)<span class="hlx-badge" style="margin-right:6px;">{{ $typeLabel }}</span>@endif
                            @if($detailRoute)<a href="{{ $detailRoute }}" class="hlx-link">{{ $vs->name }}</a>@else{{ $vs->name }}@endif
                        </td>
                        <td data-label="{{ __('Server Address') }}">
                            @if($addrUrl)
                                <a href="{{ $addrUrl }}" class="hlx-link" data-no-spa @if($external) target="_blank" rel="noopener" @endif>{{ $addrText }}</a>
                            @else
                                <span class="hlx-muted">—</span>
                            @endif
                        </td>
                        <td data-label="{{ __('Password') }}" class="hlx-muted">{{ (int) $vs->serverType === 0 && !empty($vs->password) ? $vs->password : '—' }}</td>
                        <td data-label="{{ __('Channels') }}">{{ $vs->channels ?? '—' }}</td>
                        <td data-label="{{ __('Slots used') }}">
                            @if($vs->slotsUsed !== null){{ $vs->slotsUsed }}{{ $vs->slotsMax ? '/' . format_number($vs->slotsMax) : '' }}@else — @endif
                        </td>
                        <td data-label="{{ __('Notes') }}" class="hlx-muted is-wrap">{{ $vs->descr }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endif

<p class="hlx-muted" style="font-size:var(--font-size-sm);">
    {!! __('All statistics are generated in real time. Event history is kept for each player\'s most recent :days days of activity.', [
        'days' => '<strong>' . (int) config('services.hlstats.history_days', 28) . '</strong>',
    ]) !!}
    @if($globalStats['lastKill'])
        {{ __('Last Kill') }} <strong>{{ \Carbon\Carbon::parse($globalStats['lastKill'])->locale(app()->getLocale())->translatedFormat('H:i:s, l d F Y') }}</strong>.
    @endif
</p>

</x-layouts.app>
