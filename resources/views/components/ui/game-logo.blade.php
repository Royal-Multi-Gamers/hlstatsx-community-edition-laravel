@props(['game' => '', 'size' => 16])
@if($game)
    <img src="{{ asset('hlstatsimg/games/' . $game . '/game.png') }}" alt="{{ $game }}" title="{{ $game }}"
         {{ $attributes->merge(['class' => 'hlx-game-logo', 'style' => 'width:' . (int) $size . 'px; height:' . (int) $size . 'px;']) }}
         onerror="this.style.display='none'">
@endif
