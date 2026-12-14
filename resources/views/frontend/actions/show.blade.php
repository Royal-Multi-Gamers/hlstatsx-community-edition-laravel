<x-layouts.app
    :title="($action->description ?? 'Action Detail') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Action Statistics' => route('actions.index', ['game' => $game]), $action->description => null]"
    :gameNav="$game"
    activeTab="actions">

    <div class="hlx-page-head">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">{{ $action->description }}</h1>
            <p class="hlx-page-subtitle">
                {!! __('From a total of :count achievements', ['count' => '<strong>' . format_number($total) . '</strong>']) !!}
            </p>
        </div>
        <a href="{{ route('actions.index', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Back to Action Statistics') }}</a>
    </div>

    <section class="hlx-card" aria-labelledby="action-players">
        <div class="hlx-card__header">
            <h2 id="action-players" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Players') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Rank') }}</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col" class="is-num">{{ __('Achieved') }}</th>
                    <th scope="col" class="is-num">{{ __('Skill Bonus Total') }}</th>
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
                        <td data-label="{{ __('Achieved') }}" class="is-num"><strong>{{ format_number($row->achieved) }}</strong></td>
                        <td data-label="{{ __('Skill Bonus Total') }}" class="is-num">{{ format_number($row->skill_bonus) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="hlx-empty">{{ __('No players found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($players->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$players" /></div>
        @endif
    </section>

</x-layouts.app>
