<x-layouts.app
    :title="$role->name . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Roles' => route('roles.index', ['game' => $game]), $role->name => null]"
    :gameNav="$game"
    activeTab="roles">

@php
    $img      = asset('hlstatsimg/games/' . $realgame . '/roles/' . rawurlencode(strtolower($role->code) . '.png'));
    $fallback = asset('hlstatsimg/games/' . $realgame . '/roles/default.png');
@endphp

<div class="hlx-page-head">
    <div class="hlx-row" style="flex-wrap:nowrap; min-width:0;">
        <img src="{{ $img }}" alt="" width="64" height="64" style="object-fit:contain; flex-shrink:0;"
             onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">{{ $role->name }}</h1>
            <p class="hlx-page-subtitle hlx-mono">{{ $role->code }}</p>
        </div>
    </div>
    <a href="{{ route('roles.index', ['game' => $game]) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Roles') }}</a>
</div>

<section class="hlx-card" aria-labelledby="role-players">
    <div class="hlx-card__header">
        <h2 id="role-players" class="hlx-card__title"><x-ui.icon name="trophy" /> {{ __('Top Players') }}</h2>
    </div>
    @if($players->isEmpty())
        <div class="hlx-empty">{{ __('No players found.') }}</div>
    @else
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('Skill') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($players as $i => $player)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . ($i + 1) => $i < 3])>{{ $i + 1 }}</span></td>
                        <td data-primary>
                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                <x-ui.flag :code="$player->flag ?? ''" />
                                <a href="{{ route('players.show', $player->playerId) }}" class="hlx-link hlx-truncate">{{ $player->lastName }}</a>
                            </span>
                        </td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($player->kills) }}</td>
                        <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ format_number($player->skill) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>

</x-layouts.app>
