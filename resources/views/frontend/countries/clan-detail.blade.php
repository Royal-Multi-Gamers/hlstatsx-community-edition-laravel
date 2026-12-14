<x-layouts.app
    :title="($country->country ?: $flag) . ' — ' . __('Country Clans') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Countries' => route('countries.index', ['game' => $game]), __('Country Clans') => route('countries.clans', ['game' => $game]), $country->country ?: $flag => null]"
    :gameNav="$game"
    activeTab="countries">

<div class="hlx-page-head">
    <div class="hlx-row" style="flex-wrap:nowrap; min-width:0;">
        <x-ui.flag :code="$flag" size="32" />
        <h1 class="hlx-page-title">{{ $country->country ?: $flag }}</h1>
    </div>
    <a href="{{ route('countries.clans', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Country Clans') }}</a>
</div>

<section class="hlx-card" aria-labelledby="country-clans">
    <div class="hlx-card__header">
        <h2 id="country-clans" class="hlx-card__title"><x-ui.icon name="shield" /> {{ __('Clans') }}</h2>
        <span class="hlx-badge hlx-badge--accent">{{ format_number($clans->total()) }}</span>
    </div>
    @if($clans->isEmpty())
        <div class="hlx-empty">{{ __('No clans found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('Clan') }}</th>
                    <th scope="col" class="is-num">{{ __('Members') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                    <th scope="col" class="is-num">{{ __('K/D') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $i = $clans->firstItem(); @endphp
                @foreach($clans as $clan)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . $i => $i <= 3])>{{ $i++ }}</span></td>
                        <td data-primary class="is-wrap">
                            <a href="{{ route('clans.show', [$clan->clanId, 'game' => $game]) }}" class="hlx-link">
                                @if($clan->tag)<span class="hlx-badge hlx-badge--accent">{{ $clan->tag }}</span>@endif
                                {{ $clan->name }}
                            </a>
                        </td>
                        <td data-label="{{ __('Members') }}" class="is-num">{{ format_number($clan->member_count) }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($clan->kills) }}</strong></td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($clan->deaths) }}</td>
                        <td data-label="{{ __('K/D') }}" class="is-num">{{ $clan->deaths > 0 ? format_number($clan->kills / $clan->deaths, 2) : format_number($clan->kills) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($clans->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$clans" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
