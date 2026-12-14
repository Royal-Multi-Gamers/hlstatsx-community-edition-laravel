@props(['game' => null, 'active' => null])

@php
    $gameCode     = is_object($game) ? $game->code : ($game ?? '');
    $realGameCode = $gameCode
        ? (is_object($game)
            ? ($game->realgame ?? $game->code)
            : (\Illuminate\Support\Facades\DB::table('hlstats_Games')->where('code', $gameCode)->value('realgame') ?? $gameCode))
        : '';
    $tabs = [
        'servers'   => ['label' => __('Servers'),   'route' => 'game.show',         'params' => [$gameCode], 'section' => 'servers'],
        'chat'      => ['label' => __('Chat'),      'route' => 'chat.index',        'params' => [],          'query'   => ['game' => $gameCode]],
        'players'   => ['label' => __('Players'),   'route' => 'players.index',     'params' => [],          'query'   => ['game' => $gameCode]],
        'clans'     => ['label' => __('Clans'),     'route' => 'clans.index',       'params' => [],          'query'   => ['game' => $gameCode]],
        'countries' => ['label' => __('Countries'), 'route' => 'countries.index',   'params' => [],          'query'   => ['game' => $gameCode]],
        'awards'    => ['label' => __('Awards'),    'route' => 'awards.index',      'params' => [],          'query'   => ['game' => $gameCode]],
        'actions'   => ['label' => __('Actions'),   'route' => 'actions.index',     'params' => [],          'query'   => ['game' => $gameCode]],
        'weapons'   => ['label' => __('Weapons'),   'route' => 'weapons.index',     'params' => [],          'query'   => ['game' => $gameCode]],
        'maps'      => ['label' => __('Maps'),      'route' => 'maps.index',        'params' => [],          'query'   => ['game' => $gameCode]],
        'bans'      => ['label' => __('Bans'),      'route' => 'bans.index',        'params' => [],          'query'   => ['game' => $gameCode]],
    ];
@endphp

<nav class="hlx-subnav" aria-label="{{ __('Game sections') }}">
    <div class="hlx-subnav__inner">
        @if($gameCode)
            <x-ui.game-logo :game="$realGameCode" :size="20" style="margin:0 6px 0 4px;" />
        @endif
        @foreach($tabs as $key => $tab)
            @php
                $url = isset($tab['query'])
                    ? route($tab['route'], $tab['params']) . '?' . http_build_query($tab['query'])
                    : route($tab['route'], $tab['params']);
                $isActive = $active === $key;
            @endphp
            <a href="{{ $url }}" @class(['hlx-nav-tab', 'active' => $isActive]) @if($isActive) aria-current="page" @endif>
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</nav>
