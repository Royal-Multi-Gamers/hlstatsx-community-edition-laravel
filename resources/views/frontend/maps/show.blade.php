<x-layouts.app
    :title="$map . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Map Statistics' => route('maps.index', ['game' => $game]), $map => null]"
    :gameNav="$game"
    activeTab="maps">

    <div class="hlx-page-head">
        <div style="min-width:0;">
            <h1 class="hlx-page-title hlx-truncate">{{ $map }}</h1>
            <p class="hlx-page-subtitle">
                {!! __('From a total of :kills kills', ['kills' => '<strong>' . format_number($totals->total_kills ?? 0) . '</strong>']) !!}
            </p>
        </div>
        <a href="{{ route('maps.index', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Back to Map Statistics') }}</a>
    </div>

    <section class="hlx-card" aria-labelledby="map-players">
        <div class="hlx-card__header">
            <h2 id="map-players" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Players') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills on :map', ['map' => $map]) }}</th>
                    <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                    <th scope="col" class="is-num">{{ __('Hpk') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = $players->firstItem(); @endphp
                @forelse($players as $row)
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank++ }}</span></td>
                        <td data-primary>
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.flag :code="$row->flag ?? ''" />
                                <a href="{{ route('players.show', $row->playerId) }}" class="hlx-link hlx-truncate">{{ $row->lastName }}</a>
                            </span>
                        </td>
                        <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($row->frags) }}</strong></td>
                        <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($row->headshots) }}</td>
                        <td data-label="{{ __('Hpk') }}" class="is-num">{{ format_number($row->hpk, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-empty">{{ __('No players found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($players->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$players" /></div>
        @endif
    </section>

</x-layouts.app>
