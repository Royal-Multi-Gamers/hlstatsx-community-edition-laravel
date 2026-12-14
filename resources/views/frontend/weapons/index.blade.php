<x-layouts.app
    :title="__('Weapon Statistics') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Weapon Statistics' => null]"
    :gameNav="$game"
    activeTab="weapons">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Weapon Statistics') }}</h1>
            <p class="hlx-page-subtitle">
                {!! __('From a total of :kills kills with :headshots headshots', [
                    'kills' => '<strong>' . format_number($totalKills) . '</strong>',
                    'headshots' => '<strong>' . format_number($totalHeadshots) . '</strong>',
                ]) !!}
            </p>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="weapons-list">
        <div class="hlx-card__header">
            <h2 id="weapons-list" class="hlx-card__title"><x-ui.icon name="crosshair" /> {{ __('Weapons') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Weapon') }}</th>
                    <th scope="col" class="is-num">{{ __('Modifier') }}</th>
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
                @php $rank = $weapons->firstItem(); @endphp
                @forelse($weapons as $w)
                    @php $wImgPath = 'hlstatsimg/games/' . $realgame . '/weapons/' . strtolower($w->code) . '.png'; @endphp
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank++ }}</span></td>
                        <td data-primary>
                            <a href="{{ route('weapons.show', [$w->code, 'game' => $game]) }}" class="hlx-link hlx-row" style="flex-wrap:nowrap;">
                                <img src="{{ asset($wImgPath) }}" alt="" loading="lazy" style="height:40px; width:auto; max-width:120px; object-fit:contain;" onerror="this.style.display='none'">
                                <span>{{ $w->name }}</span>
                            </a>
                        </td>
                        <td data-label="{{ __('Modifier') }}" class="is-num">{{ format_number($w->modifier, 2) }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($w->kills) }}</strong></td>
                        <td data-label="{{ __('Kills') }} %" class="is-num hlx-muted">{{ format_number($w->kpercent, 1) }}%</td>
                        <td data-label="{{ __('Ratio') }}">
                            <div class="hlx-progress" style="width:100%; min-width:80px;" role="progressbar" aria-label="{{ __('Kills') }} %" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) min(100, $w->kpercent) }}">
                                <div class="hlx-progress__bar" style="width:{{ min(100, $w->kpercent) }}%;"></div>
                            </div>
                        </td>
                        <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($w->headshots) }}</td>
                        <td data-label="{{ __('Headshots') }} %" class="is-num hlx-muted">{{ format_number($w->hpercent, 1) }}%</td>
                        <td data-label="{{ __('Ratio') }}">
                            <div class="hlx-progress" style="width:100%; min-width:80px;" role="progressbar" aria-label="{{ __('Headshots') }} %" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) min(100, $w->hpercent) }}">
                                <div class="hlx-progress__bar" style="width:{{ min(100, $w->hpercent) }}%;"></div>
                            </div>
                        </td>
                        <td data-label="{{ __('HS:K') }}" class="is-num">{{ format_number($w->hpk, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="hlx-empty">{{ __('No weapons found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($weapons->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$weapons" /></div>
        @endif
    </section>

</x-layouts.app>
