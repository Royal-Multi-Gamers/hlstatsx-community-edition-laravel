<x-layouts.app
    :title="__('Chat Log') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Chat' => null]"
    :gameNav="$game"
    activeTab="chat">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Chat Log') }}</h1>
        </div>
    </div>

    <section class="hlx-card" aria-labelledby="chat-list">
        <div class="hlx-card__header">
            <h2 id="chat-list" class="hlx-card__title"><x-ui.icon name="chat" /> {{ __('Message') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col" style="width:160px;">{{ __('Date') }}</th>
                    <th scope="col" style="width:200px;">{{ __('Player') }}</th>
                    <th scope="col">{{ __('Message') }}</th>
                    <th scope="col" style="width:80px;">{{ __('Type') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                    <tr>
                        <td data-label="{{ __('Date') }}" class="hlx-mono hlx-muted" style="font-size:var(--font-size-sm); white-space:nowrap;">
                            {{ \Carbon\Carbon::parse($msg->eventTime)->format('Y-m-d H:i:s') }}
                        </td>
                        <td data-primary>
                            @if($msg->player)
                                <x-ui.player-link :player="$msg->player" />
                            @else
                                <span class="hlx-muted">{{ __('Unknown') }}</span>
                            @endif
                        </td>
                        <td data-label="{{ __('Message') }}" class="is-wrap" style="word-break:break-word;">{{ $msg->message }}</td>
                        <td data-label="{{ __('Type') }}">
                            <span @class(['hlx-badge', 'hlx-badge--accent' => $msg->messageMode])>{{ $msg->messageMode ? __('Team') : __('All') }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="hlx-empty">{{ __('No chat messages found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($messages->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$messages" /></div>
        @endif
    </section>

</x-layouts.app>
