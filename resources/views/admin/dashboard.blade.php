<x-layouts.admin title="Dashboard">
@php
    $games    = $dashboardCharts['playersByGame'];
    $gamesMax = max(1, ...($games['data'] ?: [1]));
    $expired  = $dashboardCharts['bansStatus']['data'][1] ?? 0;
    $tiles = [
        ['icon' => 'users',     'value' => $stats['players'],          'label' => __('Players'),     'url' => route('admin.players.index'), 'hint' => format_number($globalStats['players'] ?? 0) . ' ' . __('ranked')],
        ['icon' => 'shield',    'value' => $stats['clans'],            'label' => __('Clans'),       'url' => route('admin.clans.index'),   'hint' => null],
        ['icon' => 'server',    'value' => $stats['servers'],          'label' => __('Servers'),     'url' => route('admin.servers.index'), 'hint' => null],
        ['icon' => 'gamepad',   'value' => $stats['games'],            'label' => __('Games'),       'url' => route('admin.games.index'),   'hint' => null],
        ['icon' => 'crosshair', 'value' => $globalStats['kills'] ?? 0, 'label' => __('Total kills'), 'url' => null,                         'hint' => null],
        ['icon' => 'ban',       'value' => $stats['bans'],             'label' => __('Active bans'), 'url' => route('admin.bans.index'),    'hint' => format_number($expired) . ' ' . __('expired')],
    ];
@endphp

    {{-- Version --}}
    @if($versionInfo['upToDate'] === false)
        <div class="hlx-alert hlx-alert--warning admin-flash" role="status" style="align-items:center; justify-content:space-between; flex-wrap:wrap;">
            <span class="hlx-row" style="gap:10px;">
                <x-ui.icon name="refresh" />
                <span>
                    <strong>{{ __('Update available') }} — v{{ $versionInfo['latestTag'] }}</strong>
                    @if(!empty($versionInfo['latest']['name']))<span class="hlx-muted"> · {{ $versionInfo['latest']['name'] }}</span>@endif
                    <span class="hlx-muted" style="display:block; font-size:var(--font-size-sm);">{{ __('Installed:') }} v{{ $versionInfo['installed'] }}</span>
                </span>
            </span>
            <span class="hlx-row" style="gap:8px;">
                <a href="{{ route('admin.update.index') }}" class="hlx-btn hlx-btn--primary hlx-btn--sm">{{ __('Update') }}</a>
                @if(!empty($versionInfo['latest']['html_url']))
                    <a href="{{ $versionInfo['latest']['html_url'] }}" target="_blank" rel="noopener" class="hlx-btn hlx-btn--secondary hlx-btn--sm">{{ __('Release notes') }} <x-ui.icon name="external" /></a>
                @endif
            </span>
        </div>
    @else
        <p class="hlx-muted hlx-row" style="gap:6px; margin:0 0 var(--card-gap); font-size:var(--font-size-sm);">
            <span @class(['hlx-status-dot', 'hlx-status-online' => $versionInfo['upToDate'] === true])></span>
            v{{ $versionInfo['installed'] }} — {{ $versionInfo['upToDate'] === true ? __('Up to date') : __('Could not check for updates') }}
        </p>
    @endif

    <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('General Statistics') }}" style="margin-bottom:var(--card-gap);">
        @foreach($tiles as $tile)
            <div class="hlx-stat">
                <span class="hlx-stat__icon"><x-ui.icon :name="$tile['icon']" /></span>
                <div>
                    <div class="hlx-stat__value">{{ format_number($tile['value']) }}</div>
                    <div class="hlx-stat__label">
                        @if($tile['url'])<a href="{{ $tile['url'] }}" class="hlx-link">{{ $tile['label'] }}</a>@else{{ $tile['label'] }}@endif
                    </div>
                    @if($tile['hint'])<div class="hlx-stat__hint">{{ $tile['hint'] }}</div>@endif
                </div>
            </div>
        @endforeach
    </section>

    <div class="hlx-row" style="justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
        <h2 class="hlx-card__title" style="margin:0;"><x-ui.icon name="activity" /> {{ __('Activity') }}</h2>
        <nav class="hlx-row" style="gap:6px;" aria-label="{{ __('Period') }}">
            @foreach([7, 30, 90] as $days)
                <a href="{{ route('admin.dashboard', ['period' => $days]) }}"
                   @class(['hlx-btn', 'hlx-btn--sm', 'hlx-btn--primary' => (int) $period === $days, 'hlx-btn--secondary' => (int) $period !== $days])
                   @if((int) $period === $days) aria-current="page" @endif>{{ $days }} {{ __('days') }}</a>
            @endforeach
        </nav>
    </div>

    <div class="hlx-grid hlx-grid--2" style="margin-bottom:var(--card-gap);">
        @foreach([
            ['title' => __('Kills (last :days days)', ['days' => $period]),       'type' => 'line', 'series' => __('Kills'),       'chart' => $dashboardCharts['killsPerDay']],
            ['title' => __('Connections (last :days days)', ['days' => $period]), 'type' => 'bar',  'series' => __('Connections'), 'chart' => $dashboardCharts['connectionsPerDay']],
        ] as $c)
            <section class="hlx-card">
                <header class="hlx-card__header"><h3 class="hlx-card__title">{{ $c['title'] }}</h3></header>
                <div class="hlx-card__body">
                    <x-charts.activity-chart :type="$c['type']" :labels="$c['chart']['labels']" :data="$c['chart']['data']" :label="$c['series']" height="220px" />
                </div>
            </section>
        @endforeach
    </div>

    <section class="hlx-card">
        <header class="hlx-card__header"><h3 class="hlx-card__title"><x-ui.icon name="gamepad" /> {{ __('Top games by ranked players') }}</h3></header>
        <div class="hlx-card__body">
            @forelse($games['labels'] as $i => $name)
                <div style="display:grid; grid-template-columns:minmax(0, 1fr) auto; gap:4px 12px; margin-bottom:10px;">
                    <span class="hlx-truncate">{{ $name }}</span>
                    <strong class="is-num">{{ format_number($games['data'][$i]) }}</strong>
                    <div class="hlx-progress" style="grid-column:1 / -1;"><div class="hlx-progress__bar" style="width:{{ round(100 * $games['data'][$i] / $gamesMax) }}%;"></div></div>
                </div>
            @empty
                <p class="hlx-empty">{{ __('No data available.') }}</p>
            @endforelse
        </div>
    </section>

</x-layouts.admin>
