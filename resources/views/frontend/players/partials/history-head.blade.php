{{-- Shared heading + sub-navigation for the player history pages. Expects $player, $active (events|sessions|awards|chat), $subtitle. --}}
<div class="hlx-page-head">
    <div class="min-w-0">
        <h1 class="hlx-page-title hlx-row">
            <x-ui.flag :code="$player->flag ?? ''" :size="24" />
            <span class="hlx-truncate">{{ $player->lastName }}</span>
        </h1>
        <p class="hlx-page-subtitle">{{ $subtitle }}</p>
    </div>
    <a href="{{ route('players.show', $player->playerId) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm">
        <x-ui.icon name="user" /> {{ __('Back to Profile') }}
    </a>
</div>

<nav class="hlx-tabs" aria-label="{{ __('History:') }}" style="margin-bottom:var(--card-gap);">
    @foreach([
        'events'   => ['route' => 'players.events',   'label' => __('Events'),   'icon' => 'activity'],
        'sessions' => ['route' => 'players.sessions', 'label' => __('Sessions'), 'icon' => 'clock'],
        'awards'   => ['route' => 'players.awards',   'label' => __('Awards'),   'icon' => 'trophy'],
        'chat'     => ['route' => 'players.chat',     'label' => __('Chat'),     'icon' => 'chat'],
    ] as $key => $item)
        <a href="{{ route($item['route'], $player->playerId) }}" @class(['hlx-tab', 'is-active' => $active === $key])
           @if($active === $key) aria-current="page" @endif>
            <x-ui.icon :name="$item['icon']" /> {{ $item['label'] }}
        </a>
    @endforeach
</nav>
