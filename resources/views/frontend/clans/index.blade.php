<x-layouts.app
    :title="__('Clans') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Clans' => null]"
    :gameNav="$game"
    activeTab="clans">

    @php
        $fmtTime = function (int $secs): string {
            return sprintf('%dd %02d:%02dh', intdiv($secs, 86400), intdiv($secs % 86400, 3600), intdiv($secs % 3600, 60));
        };
        $sortUrl = fn (string $key) => route('clans.index', array_filter(['game' => $game, 'sort' => $key]));
        $sorts = [
            'avg_skill'             => __('Avg Points'),
            'name'                  => __('Clan'),
            'tag'                   => __('Tag'),
            'members_count'         => __('Members'),
            'total_connection_time' => __('Connection Time'),
            'kills'                 => __('Kills'),
            'deaths'                => __('Deaths'),
        ];
        $th = function (string $key, string $label, bool $num = false) use ($sort, $sortUrl) {
            $active = $sort === $key ? ' aria-sort="descending"' : '';
            return '<th scope="col"' . ($num ? ' class="is-num"' : '') . $active . '><a href="' . e($sortUrl($key)) . '">' . e($label) . '</a></th>';
        };
    @endphp

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Clans') }}</h1>
            <p class="hlx-page-subtitle">{{ __('Clan ranking') }} · {{ format_number($clans->total(), 0, ',', ' ') }} {{ __('Clans') }}</p>
        </div>
        <form method="GET" action="{{ route('clans.index') }}" class="hlx-toolbar" x-data>
            @if($game)<input type="hidden" name="game" value="{{ $game }}">@endif
            <div class="hlx-toolbar__field">
                <label class="hlx-label" for="clans-sort">{{ __('Sort by') }}</label>
                <select id="clans-sort" name="sort" class="hlx-select" x-on:change="$el.form.requestSubmit()">
                    @foreach($sorts as $key => $label)
                        <option value="{{ $key }}" @selected($sort === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <noscript><button type="submit" class="hlx-btn hlx-btn--secondary">{{ __('Sort by') }}</button></noscript>
        </form>
    </div>

    <section class="hlx-card" aria-labelledby="clans-ranking">
        <div class="hlx-card__header">
            <h2 id="clans-ranking" class="hlx-card__title"><x-ui.icon name="shield" /> {{ __('Clan ranking') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    {!! $th('name', __('Clan')) !!}
                    {!! $th('tag', __('Tag')) !!}
                    {!! $th('avg_skill', __('Avg Points'), true) !!}
                    {!! $th('members_count', __('Members'), true) !!}
                    <th scope="col">{{ __('Activity') }}</th>
                    {!! $th('total_connection_time', __('Connection Time'), true) !!}
                    {!! $th('kills', __('Kills'), true) !!}
                    {!! $th('deaths', __('Deaths'), true) !!}
                    <th scope="col" class="is-num">{{ __('K:D') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = $clans->firstItem(); @endphp
                @forelse($clans as $clan)
                    @php
                        $activity = (float) ($clan->avg_activity ?? 0);
                        $k = (int) ($clan->kills ?? 0);
                        $d = (int) ($clan->deaths ?? 0);
                    @endphp
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank }}</span></td>
                        <td data-primary>
                            <a href="{{ route('clans.show', $clan->clanId) }}" class="hlx-link hlx-truncate" style="display:inline-block; vertical-align:bottom; max-width:260px; font-weight:var(--font-weight-bold);">{{ $clan->name }}</a>
                        </td>
                        <td data-label="{{ __('Tag') }}">@if($clan->tag !== '' && $clan->tag !== null)<span class="hlx-badge hlx-mono">{{ $clan->tag }}</span>@else<span class="hlx-muted">—</span>@endif</td>
                        <td data-label="{{ __('Avg Points') }}" class="is-num"><strong>{{ format_number($clan->avg_skill ?? 0) }}</strong></td>
                        <td data-label="{{ __('Members') }}" class="is-num">{{ $clan->members_count ?? 0 }}</td>
                        <td data-label="{{ __('Activity') }}" style="min-width:100px;">
                            <div style="width:100%; max-width:140px;" data-tooltip="{{ format_number($activity, 2) }}%">
                                <x-ui.activity-bar :score="$activity" :max="100" />
                            </div>
                        </td>
                        <td data-label="{{ __('Connection Time') }}" class="is-num hlx-mono">{{ $fmtTime((int) ($clan->total_connection_time ?? 0)) }}</td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($k) }}</td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($d) }}</td>
                        <td data-label="{{ __('K:D') }}" class="is-num">{{ $d > 0 ? format_number($k / $d, 2) : $k }}</td>
                    </tr>
                    @php $rank++; @endphp
                @empty
                    <tr><td colspan="10" class="hlx-empty">{{ __('No clans found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($clans->hasPages())
            <div class="hlx-card__footer">
                <x-ui.pagination :paginator="$clans" />
            </div>
        @endif
    </section>

</x-layouts.app>
