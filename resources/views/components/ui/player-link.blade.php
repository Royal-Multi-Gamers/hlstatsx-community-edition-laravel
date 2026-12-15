@props(['player', 'avatar' => null])

<span style="display:inline-flex; align-items:center; gap:4px;">
    {{-- avatar: null = no avatar column, '' = placeholder with the name's initial --}}
    @if(!is_null($avatar))
        @if($avatar !== '')
            <img src="{{ $avatar }}" alt="" class="hlx-avatar" width="32" height="32" loading="lazy">
        @else
            <span class="hlx-avatar" aria-hidden="true">@if(preg_match('/[\p{L}\p{N}]/u', (string) ($player->lastName ?? ''), $initial)){{ mb_strtoupper($initial[0]) }}@else<x-ui.icon name="user" size="14" />@endif</span>
        @endif
    @endif
    @if(!empty($player->flag))
        <x-ui.flag :code="$player->flag" />
    @elseif(!empty($player->country))
        <x-ui.flag :code="$player->country" />
    @endif
    <a href="{{ route('players.show', $player->playerId) }}" class="hlx-link">
        {{ $player->lastName ?? 'Unknown' }}
    </a>
</span>
