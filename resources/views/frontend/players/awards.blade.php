<x-layouts.app
    :title="($player->lastName ?? __('Player')) . ' — ' . __('Awards')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => route('players.index', ['game' => $player->game]), $player->lastName => route('players.show', $player->playerId), 'Awards' => null]"
    :gameNav="$player->game"
    activeTab="players">

@include('frontend.players.partials.history-head', ['active' => 'awards', 'subtitle' => __('Awards History')])

<section class="hlx-card" aria-labelledby="player-awards">
    <div class="hlx-card__header">
        <h2 id="player-awards" class="hlx-card__title">
            <x-ui.icon name="trophy" /> {{ __('Awards History') }}
            ({{ $awards->total() }} {{ $awards->total() !== 1 ? __('awards') : __('award') }})
        </h2>
    </div>
    @if($awards->isEmpty())
        <div class="hlx-empty">{{ __('No awards found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Date Last Earned') }}</th>
                    <th scope="col">{{ __('Name') }}</th>
                    <th scope="col">{{ __('Description') }}</th>
                    <th scope="col" class="is-num">{{ __('Count') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($awards as $a)
                    <tr>
                        <td data-label="{{ __('Date Last Earned') }}" class="hlx-muted" style="white-space:nowrap;">{{ \Carbon\Carbon::parse($a->awardTime)->isoFormat('ll') }}</td>
                        <td data-primary><strong class="hlx-text">{{ $a->name }}</strong></td>
                        <td data-label="{{ __('Description') }}" class="is-wrap">{{ $a->verb }}</td>
                        <td data-label="{{ __('Count') }}" class="is-num"><span class="hlx-badge hlx-badge--accent">{{ format_number($a->count) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($awards->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$awards" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
