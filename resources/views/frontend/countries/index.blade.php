<x-layouts.app
    :title="__('Country Rankings') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Countries' => null]"
    :gameNav="$game"
    activeTab="countries">

@php
    // Sortable column header: link keeps current query, active column marked with aria-sort.
    $sortLink = fn (string $key, string $label) =>
        '<a href="' . e(request()->fullUrlWithQuery(['sort' => $key])) . '" class="hlx-link"'
        . ($sort === $key ? ' aria-current="true"' : '') . '>' . e($label) . ($sort === $key ? ' ▼' : '') . '</a>';
@endphp

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Country Rankings') }}</h1>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="countries-list">
        <div class="hlx-card__header">
            <h2 id="countries-list" class="hlx-card__title"><x-ui.icon name="globe" /> {{ __('Countries') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Country') }}</th>
                    <th scope="col" class="is-num" @if($sort === 'avg_skill') aria-sort="descending" @endif>{!! $sortLink('avg_skill', __('Avg. Points')) !!}</th>
                    <th scope="col" class="is-num" @if($sort === 'members') aria-sort="descending" @endif>{!! $sortLink('members', __('Members')) !!}</th>
                    <th scope="col" style="width:160px;">{{ __('Activity') }}</th>
                    <th scope="col" class="is-num" @if($sort === 'connection_time') aria-sort="descending" @endif>{!! $sortLink('connection_time', __('Connection Time')) !!}</th>
                    <th scope="col" class="is-num" @if($sort === 'kills') aria-sort="descending" @endif>{!! $sortLink('kills', __('Kills')) !!}</th>
                    <th scope="col" class="is-num" @if($sort === 'deaths') aria-sort="descending" @endif>{!! $sortLink('deaths', __('Deaths')) !!}</th>
                    <th scope="col" class="is-num">{{ __('K:D') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = $countries->firstItem(); @endphp
                @forelse($countries as $row)
                    @php
                        $secs = (int) $row->connection_time;
                        $timeStr = sprintf('%dd %02d:%02d:%02dh', floor($secs / 86400), floor(($secs % 86400) / 3600), floor(($secs % 3600) / 60), $secs % 60);
                        $activity = max(0, min(100, (int) $row->avg_activity));
                    @endphp
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank++ }}</span></td>
                        <td data-primary>
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.flag :code="$row->flagCode ?? ''" />
                                <a href="{{ route('players.index', ['game' => $game, 'country' => $row->country]) }}" class="hlx-link hlx-truncate">{{ $row->country ?: '—' }}</a>
                            </span>
                        </td>
                        <td data-label="{{ __('Avg. Points') }}" class="is-num hlx-mono"><strong>{{ format_number($row->avg_skill) }}</strong></td>
                        <td data-label="{{ __('Members') }}" class="is-num">{{ format_number($row->members) }}</td>
                        <td data-label="{{ __('Activity') }}" data-tooltip="{{ $activity }}%">
                            <div style="width:100%; min-width:80px;"><x-ui.activity-bar :score="$activity" :max="100" /></div>
                        </td>
                        <td data-label="{{ __('Connection Time') }}" class="is-num hlx-mono hlx-muted">{{ $timeStr }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($row->kills) }}</td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($row->deaths) }}</td>
                        <td data-label="{{ __('K:D') }}" class="is-num hlx-mono">{{ $row->kd }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="hlx-empty">{{ __('No country data found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($countries->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$countries" /></div>
        @endif
    </section>

</x-layouts.app>
