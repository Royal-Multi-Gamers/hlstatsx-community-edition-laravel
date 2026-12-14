<x-layouts.app
    :title="__('Action Statistics') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Action Statistics' => null]"
    :gameNav="$game"
    activeTab="actions">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Action Statistics') }}</h1>
            <p class="hlx-page-subtitle">
                {!! __('From a total of :count earned actions', ['count' => '<strong>' . format_number($total) . '</strong>']) !!}
            </p>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="actions-list">
        <div class="hlx-card__header">
            <h2 id="actions-list" class="hlx-card__title"><x-ui.icon name="target" /> {{ __('Actions') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Actions') }}</th>
                    <th scope="col" class="is-num">{{ __('Earned') }}</th>
                    <th scope="col" class="is-num">{{ __('Reward') }}</th>
                </tr>
            </thead>
            <tbody>
                @php $rank = $actions->firstItem(); @endphp
                @forelse($actions as $row)
                    <tr>
                        <td data-label="{{ __('Rank') }}"><span @class(['hlx-rank', 'hlx-rank--' . $rank => $rank <= 3])>{{ $rank++ }}</span></td>
                        <td data-primary class="is-wrap">
                            <a href="{{ route('actions.show', [$row->id, 'game' => $game]) }}" class="hlx-link">{{ $row->description }}</a>
                        </td>
                        <td data-label="{{ __('Earned') }}" class="is-num"><span><strong>{{ format_number($row->count) }}</strong> {{ __('times') }}</span></td>
                        <td data-label="{{ __('Reward') }}" class="is-num">{{ $row->reward_player }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="hlx-empty">{{ __('No actions found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($actions->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$actions" /></div>
        @endif
    </section>

</x-layouts.app>
