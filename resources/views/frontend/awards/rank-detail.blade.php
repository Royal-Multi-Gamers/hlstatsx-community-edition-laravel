<x-layouts.app
    :title="$rank->rankName . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Awards' => route('awards.index', ['game' => $game, 'tab' => 'ranks']), $rank->rankName => null]"
    :gameNav="$game"
    activeTab="awards">

<div class="hlx-page-head">
    <div class="hlx-row" style="flex-wrap:nowrap; min-width:0;">
        <img src="{{ asset('hlstatsimg/ranks/'.$rank->image.'.png') }}"
             alt="" width="56" height="56" style="object-fit:contain; flex-shrink:0;"
             onerror="this.onerror=()=>this.remove();this.src='{{ asset('hlstatsimg/ranks/default.png') }}'">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">{{ $rank->rankName }}</h1>
            <p class="hlx-page-subtitle">{{ format_number($rank->minKills) }} – {{ format_number($rank->maxKills) }} {{ __('kills') }}</p>
        </div>
    </div>
    <a href="{{ route('awards.index', ['game' => $game, 'tab' => 'ranks']) }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Ranks') }}</a>
</div>

<section class="hlx-card" aria-labelledby="rank-players">
    <div class="hlx-card__header">
        <h2 id="rank-players" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Players with this rank') }}</h2>
        <span class="hlx-badge hlx-badge--accent">{{ format_number($players->total()) }}</span>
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
                @php $i = $players->firstItem(); @endphp
                @foreach($players as $player)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . $i => $i <= 3])>{{ $i++ }}</span></td>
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
        @if($players->hasPages())
            <div class="hlx-card__footer"><x-ui.pagination :paginator="$players" /></div>
        @endif
    @endif
</section>

</x-layouts.app>
