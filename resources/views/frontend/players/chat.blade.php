<x-layouts.app
    :title="($player->lastName ?? __('Player')) . ' — ' . __('Chat')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => route('players.index', ['game' => $player->game]), $player->lastName => route('players.show', $player->playerId), 'Chat' => null]"
    :gameNav="$player->game"
    activeTab="players">

@include('frontend.players.partials.history-head', ['active' => 'chat', 'subtitle' => __('Chat History')])

{{-- Filter form (GET, submitted while typing) --}}
<form method="GET" action="{{ route('players.chat', $player->playerId) }}" class="hlx-card" style="margin-bottom:var(--card-gap);" x-data>
    <div class="hlx-card__body">
        <div class="hlx-toolbar">
            <div class="hlx-toolbar__field hlx-toolbar__field--grow">
                <label class="hlx-label" for="chat-filter">{{ __('Filter') }}</label>
                <input type="search" id="chat-filter" name="filter" value="{{ $filter ?? '' }}" class="hlx-input"
                       placeholder="{{ __('Filter messages…') }}" autocomplete="off"
                       x-on:input.debounce.400ms="$el.form.requestSubmit()">
            </div>
            <div class="hlx-toolbar__field">
                <button type="submit" class="hlx-btn hlx-btn--primary"><x-ui.icon name="search" /> {{ __('Filter') }}</button>
            </div>
            @if($filter)
                <div class="hlx-toolbar__field">
                    <a href="{{ route('players.chat', $player->playerId) }}" class="hlx-btn hlx-btn--ghost"><x-ui.icon name="close" /> {{ __('Clear') }}</a>
                </div>
            @endif
        </div>
    </div>
</form>

<section class="hlx-card" aria-labelledby="player-chat">
    <div class="hlx-card__header">
        <h2 id="player-chat" class="hlx-card__title">
            <x-ui.icon name="chat" /> {{ __('Chat History') }}
            ({{ $chat->total() }} {{ $chat->total() !== 1 ? __('messages') : __('message') }})
        </h2>
    </div>
    @if($chat->isEmpty())
        <div class="hlx-empty">{{ __('No chat messages found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Date') }}</th>
                    <th scope="col">{{ __('Message') }}</th>
                    <th scope="col">{{ __('Server') }}</th>
                    <th scope="col">{{ __('Map') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chat as $msg)
                    @php
                        $isTeam  = str_starts_with($msg->message, '(Team)');
                        $isSquad = str_starts_with($msg->message, '(Squad)');
                    @endphp
                    <tr>
                        <td data-label="{{ __('Date') }}" class="hlx-muted" style="white-space:nowrap;">{{ \Carbon\Carbon::parse($msg->eventTime)->isoFormat('lll') }}</td>
                        <td data-primary class="is-wrap" @if($isTeam) style="color:var(--link);" @elseif($isSquad) style="color:var(--accent-secondary);" @endif>{{ $msg->message }}</td>
                        <td data-label="{{ __('Server') }}" class="hlx-muted">
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.game-logo :game="$realgame" :size="14" />
                                {{ $msg->serverName }}
                            </span>
                        </td>
                        <td data-label="{{ __('Map') }}" class="hlx-muted">{{ $msg->map }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($chat->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$chat->withQueryString()" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
