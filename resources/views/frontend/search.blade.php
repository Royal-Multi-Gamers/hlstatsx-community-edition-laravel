<x-layouts.app
    :title="__('Search') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Search' => null]">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Search') }}</h1>
            @if($query)
                <p class="hlx-page-subtitle" aria-live="polite">{{ __(':count result(s) for ":query"', ['count' => $results->count(), 'query' => $query]) }}</p>
            @endif
        </div>
    </div>

    {{-- Search form --}}
    <section class="hlx-card" style="margin-bottom:var(--card-gap);" aria-label="{{ __('Search') }}">
        <form method="GET" action="{{ route('search') }}" class="hlx-card__body hlx-toolbar" role="search">
            <input type="hidden" name="game" value="{{ $game }}">
            <div class="hlx-toolbar__field hlx-toolbar__field--grow">
                <label class="hlx-label" for="search-q">{{ __('Player') }}</label>
                <input type="search" id="search-q" name="q" value="{{ $query }}" class="hlx-input"
                       placeholder="{{ __('Search player name...') }}" autofocus>
            </div>
            <button type="submit" class="hlx-btn hlx-btn--primary"><x-ui.icon name="search" /> {{ __('Search') }}</button>
        </form>
    </section>

    @if($query)
        <section class="hlx-card" aria-labelledby="search-results">
            <div class="hlx-card__header">
                <h2 id="search-results" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Players') }}</h2>
                <span class="hlx-badge">{{ $results->count() }}</span>
            </div>
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Player') }}</th>
                        <th scope="col" class="is-num" aria-sort="descending">{{ __('Skill') }}</th>
                        <th scope="col" class="is-num">{{ __('Kills') }}</th>
                        <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                        <th scope="col" class="is-num">{{ __('K:D') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $player)
                        <tr>
                            <td data-primary><x-ui.player-link :player="$player" /></td>
                            <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ format_number($player->skill) }}</strong></td>
                            <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($player->kills) }}</td>
                            <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($player->deaths) }}</td>
                            <td data-label="{{ __('K:D') }}" class="is-num">{{ format_number($player->kd_ratio, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="hlx-empty">{{ __('No players found.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endif

</x-layouts.app>
