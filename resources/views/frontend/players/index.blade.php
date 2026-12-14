<x-layouts.app
    :title="__('Player Rankings') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => null]"
    :gameNav="$game"
    activeTab="players">

@php
    $gameName  = $games->firstWhere('code', $game)?->name;
    $gameNames = $games->pluck('name', 'code'); // all-games ranking: one row per player per game
    // Sortable columns: key = StatsService::getTopPlayers() allowed sort.
    $sortable = fn (string $key, string $label) => [
        'url'   => request()->fullUrlWithQuery(['sort' => $key, 'page' => null]),
        'label' => $label,
        'active'=> $sort === $key,
    ];
    $columns = [
        'skill'           => $sortable('skill', __('Points')),
        'activity'        => null,
        'connection_time' => $sortable('connection_time', __('Conn. Time')),
        'kills'           => $sortable('kills', __('Kills')),
        'deaths'          => $sortable('deaths', __('Deaths')),
        'kd_ratio'        => $sortable('kd_ratio', __('K:D')),
        'headshots'       => $sortable('headshots', __('Headshots')),
        'hs_percent'      => $sortable('hs_percent', __('HS%')),
        'accuracy'        => $sortable('accuracy', __('Accuracy')),
    ];
@endphp

<div class="hlx-page-head">
    <div>
        <h1 class="hlx-page-title">{{ __('Player Rankings') }}</h1>
        @if($gameName)
            <p class="hlx-page-subtitle">{{ $gameName }}</p>
        @endif
    </div>
</div>

{{-- Country filter banner --}}
@if(!empty($country))
    <div class="hlx-alert" style="margin-bottom:var(--card-gap); display:flex; align-items:center; justify-content:space-between; gap:8px; flex-wrap:wrap;">
        <span class="hlx-row">
            <x-ui.flag :code="$country" />
            {{ __('Players from') }} <strong>{{ $country }}</strong>
        </span>
        <a href="{{ route('players.index', array_filter(['game' => $game, 'sort' => $sort])) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm">
            <x-ui.icon name="close" /> {{ __('Clear filter') }}
        </a>
    </div>
@endif

{{-- Filters (GET form, submitted instantly) --}}
<form method="GET" action="{{ route('players.index') }}" class="hlx-card" style="margin-bottom:var(--card-gap);" x-data>
    <div class="hlx-card__body">
        <div class="hlx-toolbar">
            @if(!empty($country))<input type="hidden" name="country" value="{{ $country }}">@endif
            @if($view !== 'total')<input type="hidden" name="view" value="{{ $view }}">@endif

            <div class="hlx-toolbar__field hlx-toolbar__field--grow">
                <label class="hlx-label" for="players-search">{{ __('Find a player') }}</label>
                <input type="search" id="players-search" name="search" value="{{ $search }}" class="hlx-input"
                       placeholder="{{ __('Player name...') }}" autocomplete="off"
                       x-on:input.debounce.400ms="$el.form.requestSubmit()">
            </div>

            <div class="hlx-toolbar__field">
                <label class="hlx-label" for="players-game">{{ __('Game') }}</label>
                <select id="players-game" name="game" class="hlx-select" x-on:change="$el.form.requestSubmit()">
                    <option value="" @selected(!$gameName)>{{ __('All games') }}</option>
                    @foreach($games as $g)
                        <option value="{{ $g->code }}" @selected($g->code === $game)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="hlx-toolbar__field">
                <label class="hlx-label" for="players-period">{{ __('Period') }}</label>
                <select id="players-period" name="period" class="hlx-select" x-on:change="$el.form.requestSubmit()">
                    <option value="0" @selected(($period ?? 0) == 0)>{{ __('Global') }}</option>
                    <option value="1" @selected(($period ?? 0) == 1)>{{ __('Yesterday') }}</option>
                    <option value="2" @selected(($period ?? 0) == 2)>{{ __('Last Weekend') }}</option>
                    <option value="3" @selected(($period ?? 0) == 3)>{{ __('Last 7 Days') }}</option>
                    <option value="4" @selected(($period ?? 0) == 4)>{{ __('Last 28 Days') }}</option>
                </select>
            </div>

            <div class="hlx-toolbar__field">
                <label class="hlx-label" for="players-sort">{{ __('Ranking View') }}</label>
                <select id="players-sort" name="sort" class="hlx-select" x-on:change="$el.form.requestSubmit()">
                    <option value="skill"           @selected($sort === 'skill')>{{ __('By Skill') }}</option>
                    <option value="kills"           @selected($sort === 'kills')>{{ __('By Kills') }}</option>
                    <option value="deaths"          @selected($sort === 'deaths')>{{ __('By Deaths') }}</option>
                    <option value="headshots"       @selected($sort === 'headshots')>{{ __('By Headshots') }}</option>
                    <option value="kd_ratio"        @selected($sort === 'kd_ratio')>{{ __('By K/D') }}</option>
                    <option value="hs_percent"      @selected($sort === 'hs_percent')>{{ __('By HS%') }}</option>
                    <option value="accuracy"        @selected($sort === 'accuracy')>{{ __('By Accuracy') }}</option>
                    <option value="connection_time" @selected($sort === 'connection_time')>{{ __('By Play Time') }}</option>
                </select>
            </div>

            <div class="hlx-toolbar__field">
                <button type="submit" class="hlx-btn hlx-btn--primary"><x-ui.icon name="search" /> {{ __('Search') }}</button>
            </div>
        </div>
    </div>
</form>

{{-- Player locations map --}}
@if(!empty($playerMarkers))
    <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-labelledby="players-map">
        <div class="hlx-card__header">
            <h2 id="players-map" class="hlx-card__title"><x-ui.icon name="globe" /> {{ __('Player Locations') }} ({{ count($playerMarkers) }})</h2>
        </div>
        <div class="hlx-card__body">
            <x-maps.world-map
                containerId="playersMap"
                :markers="[]"
                :playerMarkers="$playerMarkers"
                :tileUrl="$tileUrl"
                height="280px"
            />
        </div>
    </section>
@endif

{{-- Players table --}}
<section class="hlx-card" aria-labelledby="players-ranking">
    <div class="hlx-card__header">
        <h2 id="players-ranking" class="hlx-card__title"><x-ui.icon name="trophy" /> {{ __('Player Rankings') }}</h2>
        @if($players->total())
            <span class="hlx-badge">{{ format_number($players->total()) }}</span>
        @endif
    </div>
    <table class="hlx-table hlx-table--stack">
        <thead>
            <tr>
                <th scope="col">{{ __('Rank') }}</th>
                <th scope="col">{{ __('Player') }}</th>
                @unless($gameName)<th scope="col">{{ __('Game') }}</th>@endunless
                @foreach($columns as $key => $col)
                    @if($col === null)
                        <th scope="col">{{ __('Activity') }}</th>
                    @else
                        <th scope="col" class="is-num" @if($col['active']) aria-sort="descending" @endif>
                            <a href="{{ $col['url'] }}">{{ $col['label'] }}@if($col['active']) <span aria-hidden="true">&darr;</span>@endif</a>
                        </th>
                    @endif
                @endforeach
            </tr>
        </thead>
        <tbody>
            @php $rank = $players->firstItem(); @endphp
            @forelse($players as $player)
                @php
                    $secs = (int) $player->connection_time;
                    $days = floor($secs / 86400);
                    $h    = floor(($secs % 86400) / 3600);
                    $m    = floor(($secs % 3600) / 60);
                    $s    = $secs % 60;
                @endphp
                <tr>
                    <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank }}</span></td>
                    <td data-primary><x-ui.player-link :player="$player" /></td>
                    @unless($gameName)<td data-label="{{ __('Game') }}"><span class="hlx-badge">{{ $gameNames[$player->game] ?? $player->game }}</span></td>@endunless
                    <td data-label="{{ __('Points') }}" class="is-num"><strong class="hlx-num">{{ format_number($player->skill) }}</strong></td>
                    <td data-label="{{ __('Activity') }}" class="hlx-activity-cell" style="min-width:100px;">
                        <x-ui.activity-bar :score="$player->skill" :max="$maxSkill" />
                    </td>
                    <td data-label="{{ __('Conn. Time') }}" class="is-num hlx-mono">
                        {{ $days }}d {{ str_pad($h, 2, '0', STR_PAD_LEFT) }}:{{ str_pad($m, 2, '0', STR_PAD_LEFT) }}:{{ str_pad($s, 2, '0', STR_PAD_LEFT) }}h
                    </td>
                    <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($player->kills) }}</td>
                    <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($player->deaths) }}</td>
                    <td data-label="{{ __('K:D') }}" class="is-num">{{ format_number($player->kd_ratio, 2) }}</td>
                    <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($player->headshots) }}</td>
                    <td data-label="{{ __('HS%') }}" class="is-num">{{ format_number($player->hs_percent, 2) }}%</td>
                    <td data-label="{{ __('Accuracy') }}" class="is-num">{{ format_number($player->accuracy, 1) }}%</td>
                </tr>
                @php $rank++; @endphp
            @empty
                <tr>
                    <td colspan="{{ $gameName ? 11 : 12 }}" class="hlx-empty">{{ __('No players found.') }}</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($players->hasPages())
        <div class="hlx-card__footer">
            <x-ui.pagination :paginator="$players" />
        </div>
    @endif
</section>

</x-layouts.app>
