<x-layouts.app
    :title="__('Country Clans') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Countries' => route('countries.index', ['game' => $game]), __('Country Clans') => null]"
    :gameNav="$game"
    activeTab="countries">

<div class="hlx-page-head">
    <div>
        <h1 class="hlx-page-title">{{ __('Country Clans') }}</h1>
    </div>
    <a href="{{ route('countries.index', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Country Rankings') }}</a>
</div>

@if(empty($countryClanRows))
    <div class="hlx-card hlx-empty">{{ __('No data found.') }}</div>
@else
    <section class="hlx-card" aria-labelledby="country-clans-list">
        <div class="hlx-card__header">
            <h2 id="country-clans-list" class="hlx-card__title"><x-ui.icon name="shield" /> {{ __('Clans') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('Country') }}</th>
                    <th scope="col" class="is-num">{{ __('Clans') }}</th>
                    <th scope="col" class="is-num">{{ __('Players') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($countryClanRows as $i => $row)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . ($i + 1) => $i < 3])>{{ $i + 1 }}</span></td>
                        <td data-primary>
                            <a href="{{ route('countries.clan-detail', [$row->flag, 'game' => $game]) }}" class="hlx-link hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.flag :code="$row->flag ?? ''" />
                                <span class="hlx-truncate">{{ $row->country ?: ($row->flag ?: __('Unknown')) }}</span>
                            </a>
                        </td>
                        <td data-label="{{ __('Clans') }}" class="is-num"><strong>{{ format_number($row->clan_count) }}</strong></td>
                        <td data-label="{{ __('Players') }}" class="is-num">{{ format_number($row->player_count) }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($row->kills) }}</td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($row->deaths) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endif

</x-layouts.app>
