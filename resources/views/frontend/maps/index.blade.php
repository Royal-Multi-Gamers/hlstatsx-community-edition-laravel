<x-layouts.app
    :title="__('Map Statistics') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Map Statistics' => null]"
    :gameNav="$game"
    activeTab="maps">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Map Statistics') }}</h1>
            <p class="hlx-page-subtitle">
                {!! __('From a total of :kills kills with :headshots headshots', [
                    'kills' => '<strong>' . format_number($totalKills) . '</strong>',
                    'headshots' => '<strong>' . format_number($totalHeadshots) . '</strong>',
                ]) !!}
            </p>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="maps-list">
        <div class="hlx-card__header">
            <h2 id="maps-list" class="hlx-card__title"><x-ui.icon name="map" /> {{ __('Maps') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Map') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">%</th>
                    <th scope="col" style="width:140px;">{{ __('Ratio') }}</th>
                    <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                    <th scope="col" class="is-num">%</th>
                    <th scope="col" style="width:140px;">{{ __('Ratio') }}</th>
                    <th scope="col" class="is-num">{{ __('HS:K') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = $maps->firstItem(); @endphp
                @forelse($maps as $m)
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank++ }}</span></td>
                        <td data-primary class="is-wrap">
                            <a href="{{ route('maps.show', [$m->map, 'game' => $game]) }}" class="hlx-link">{{ $m->map }}</a>
                        </td>
                        <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($m->kills) }}</strong></td>
                        <td data-label="{{ __('Kills') }} %" class="is-num hlx-muted">{{ format_number($m->kpercent, 1) }}%</td>
                        <td data-label="{{ __('Ratio') }}">
                            <div class="hlx-progress" style="width:100%; min-width:80px;" role="progressbar" aria-label="{{ __('Kills') }} %" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) min(100, $m->kpercent) }}">
                                <div class="hlx-progress__bar" style="width:{{ min(100, $m->kpercent) }}%;"></div>
                            </div>
                        </td>
                        <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($m->headshots) }}</td>
                        <td data-label="{{ __('Headshots') }} %" class="is-num hlx-muted">{{ format_number($m->hpercent, 1) }}%</td>
                        <td data-label="{{ __('Ratio') }}">
                            <div class="hlx-progress" style="width:100%; min-width:80px;" role="progressbar" aria-label="{{ __('Headshots') }} %" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) min(100, $m->hpercent) }}">
                                <div class="hlx-progress__bar" style="width:{{ min(100, $m->hpercent) }}%;"></div>
                            </div>
                        </td>
                        <td data-label="{{ __('HS:K') }}" class="is-num">{{ format_number($m->hpk, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="hlx-empty">{{ __('No maps found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($maps->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$maps" /></div>
        @endif
    </section>

</x-layouts.app>
