<x-layouts.app
    :title="($player->lastName ?? __('Player')) . ' — ' . __('Events')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => route('players.index', ['game' => $player->game]), $player->lastName => route('players.show', $player->playerId), 'Events' => null]"
    :gameNav="$player->game"
    activeTab="players">

@include('frontend.players.partials.history-head', ['active' => 'events', 'subtitle' => __('Event History')])

<section class="hlx-card" aria-labelledby="player-events">
    <div class="hlx-card__header">
        <h2 id="player-events" class="hlx-card__title"><x-ui.icon name="activity" /> {{ __('Event History') }}</h2>
        @if($events->total())
            <span class="hlx-badge">{{ format_number($events->total()) }}</span>
        @endif
    </div>
    @if($events->isEmpty())
        <div class="hlx-empty">{{ __('No events found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Date') }}</th>
                    <th scope="col">{{ __('Type') }}</th>
                    <th scope="col">{{ __('Description') }}</th>
                    <th scope="col">{{ __('Server') }}</th>
                    <th scope="col">{{ __('Map') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($events as $ev)
                    @php
                        $typeClass = match($ev->eventType) {
                            'Kill'    => 'hlx-badge--success',
                            'Death'   => 'hlx-badge--error',
                            'Connect' => 'hlx-badge--accent',
                            default   => null,
                        };
                    @endphp
                    <tr>
                        <td data-label="{{ __('Date') }}" class="hlx-muted" style="white-space:nowrap;">{{ \Carbon\Carbon::parse($ev->eventTime)->isoFormat('lll') }}</td>
                        <td data-label="{{ __('Type') }}"><span @class(['hlx-badge', $typeClass])>{{ __($ev->eventType) }}</span></td>
                        <td data-primary class="is-wrap">
                            @if($ev->otherName !== null)
                                @php $other = $ev->otherId ? '<a href="' . e(route('players.show', $ev->otherId)) . '" class="hlx-link">' . e($ev->otherName) . '</a>' : e($ev->otherName); @endphp
                                {!! __($ev->eventType === 'Kill' ? 'Killed :name with :weapon' : 'Killed by :name with :weapon', ['name' => $other, 'weapon' => e($ev->weapon)]) !!}
                                @if($ev->headshot)<span class="hlx-badge">{{ __('Headshot') }}</span>@endif
                            @else
                                {{ __($ev->eventType === 'Connect' ? 'Connected to the server' : 'Left the game') }}
                            @endif
                        </td>
                        <td data-label="{{ __('Server') }}" class="hlx-muted">
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.game-logo :game="$realgame" :size="14" />
                                {{ $ev->serverName }}
                            </span>
                        </td>
                        <td data-label="{{ __('Map') }}" class="hlx-muted">{{ $ev->map }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($events->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$events" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
