<x-layouts.app
    :title="($clan->name ?? 'Clan') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Clans' => route('clans.index', ['game' => $clan->game]), $clan->name => null]"
    :gameNav="$clan->game"
    activeTab="clans">

    <x-slot:head>
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $clan->name,
            'alternateName' => $clan->tag,
            'url' => route('clans.show', $clan->clanId),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
    </x-slot:head>

@php
    $fmt = fn ($n) => format_number($n);
    $totalKills  = (int) $members->sum('kills');
    $totalDeaths = (int) $members->sum('deaths');
    $totalHS     = (int) $members->sum('headshots');

    // Only http(s) links are rendered; a bare domain gets a scheme, anything else is dropped.
    $homepage = trim((string) ($clan->homepage ?? ''));
    if ($homepage !== '' && !preg_match('#^https?://#i', $homepage)) {
        $homepage = preg_match('#^[a-z][a-z0-9+.-]*:#i', $homepage) ? '' : 'http://' . $homepage;
    }

    $tabs = ['members' => __('Members'), 'weapons' => __('Weapons'), 'maps' => __('Maps'), 'teams' => __('Teams'), 'actions' => __('Actions')];
@endphp

{{-- Clan header --}}
<div class="hlx-page-head">
    <div class="hlx-row" style="flex-wrap:nowrap; align-items:center; gap:14px; min-width:0;">
        <span class="hlx-avatar hlx-avatar--lg" aria-hidden="true"><x-ui.icon name="shield" /></span>
        <div style="min-width:0;">
            <h1 class="hlx-page-title" style="word-break:break-word;">{{ $clan->name }}</h1>
            <div class="hlx-page-subtitle hlx-row" style="gap:6px 12px;">
                @if($clan->tag !== null && $clan->tag !== '')
                    <span><span class="hlx-muted">{{ __('Tag') }}:</span> <span class="hlx-badge">{{ $clan->tag }}</span></span>
                @endif
                <span><span class="hlx-muted">{{ __('Game') }}:</span> <a href="{{ route('game.show', $game) }}" class="hlx-link"><x-ui.game-logo :game="$realgame" :size="16" /> {{ $gameName }}</a></span>
                @if($homepage !== '')
                    <a href="{{ $homepage }}" class="hlx-link hlx-row" style="gap:4px;" target="_blank" rel="noopener nofollow" data-no-spa>
                        <x-ui.icon name="external" /> {{ __('Homepage') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Key figures --}}
<section class="hlx-grid hlx-grid--stats" aria-label="{{ __('General Statistics') }}" style="margin-bottom:var(--card-gap);">
    @foreach([
        ['icon' => 'users',     'value' => $fmt(count($members)), 'label' => __('Members')],
        ['icon' => 'star',      'value' => $fmt($members->avg('skill') ?? 0), 'label' => __('Avg Points')],
        ['icon' => 'crosshair', 'value' => $fmt($totalKills),  'label' => __('Kills')],
        ['icon' => 'skull',     'value' => $fmt($totalDeaths), 'label' => __('Deaths')],
        ['icon' => 'target',    'value' => $totalDeaths > 0 ? format_number($totalKills / $totalDeaths, 2) : $fmt($totalKills), 'label' => __('K:D')],
        ['icon' => 'trophy',    'value' => $fmt($totalHS),     'label' => __('Headshots')],
    ] as $stat)
        <div class="hlx-stat hlx-reveal">
            <span class="hlx-stat__icon"><x-ui.icon :name="$stat['icon']" /></span>
            <div>
                <div class="hlx-stat__value">{{ $stat['value'] }}</div>
                <div class="hlx-stat__label">{{ $stat['label'] }}</div>
            </div>
        </div>
    @endforeach
</section>

<div x-data="{ tab: 'members' }">

    {{-- Tab bar --}}
    <div class="hlx-tabs" role="tablist" aria-label="{{ __('Clan') }}" style="margin-bottom:var(--card-gap);">
        @foreach($tabs as $key => $label)
            <button type="button" class="hlx-tab" role="tab" id="clan-tab-{{ $key }}" aria-controls="clan-panel-{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    :aria-selected="(tab === '{{ $key }}').toString()"
                    x-on:click="tab = '{{ $key }}'">{{ $label }}</button>
        @endforeach
    </div>

    {{-- ============ MEMBERS ============ --}}
    <section class="hlx-card" id="clan-panel-members" role="tabpanel" aria-labelledby="clan-tab-members" x-show="tab === 'members'">
        <div class="hlx-card__header">
            <h2 class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Members') }} ({{ count($members) }})</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">{{ __('Player') }}</th>
                    <th scope="col" class="is-num" aria-sort="descending">{{ __('Skill') }}</th>
                    <th scope="col" class="is-num">{{ __('Kills') }}</th>
                    <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                    <th scope="col" class="is-num">{{ __('K:D') }}</th>
                    <th scope="col" class="is-num">{{ __('HS%') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $i => $player)
                    <tr>
                        <td data-label="#"><span @class(['hlx-rank', 'hlx-rank--' . ($i + 1) => $i < 3])>{{ $i + 1 }}</span></td>
                        <td data-primary><x-ui.player-link :player="$player" /></td>
                        <td data-label="{{ __('Skill') }}" class="is-num"><strong>{{ format_number($player->skill) }}</strong></td>
                        <td data-label="{{ __('Kills') }}" class="is-num">{{ format_number($player->kills) }}</td>
                        <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($player->deaths) }}</td>
                        <td data-label="{{ __('K:D') }}" class="is-num">{{ $player->deaths > 0 ? format_number($player->kills / $player->deaths, 2) : format_number($player->kills) }}</td>
                        <td data-label="{{ __('HS%') }}" class="is-num">{{ $player->kills > 0 ? format_number($player->headshots / $player->kills * 100, 1) : 0 }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="hlx-empty">{{ __('No members found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    {{-- ============ WEAPONS ============ --}}
    <section class="hlx-card" id="clan-panel-weapons" role="tabpanel" aria-labelledby="clan-tab-weapons" x-show="tab === 'weapons'" x-cloak>
        <div class="hlx-card__header">
            <h2 class="hlx-card__title"><x-ui.icon name="crosshair" /> {{ __('Weapons') }}</h2>
        </div>
        @if($weapons->isEmpty())
            <div class="hlx-empty">{{ __('No data.') }}</div>
        @else
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col"><span class="hlx-sr-only">{{ __('Image') }}</span></th>
                        <th scope="col">{{ __('Weapon') }}</th>
                        <th scope="col" class="is-num" aria-sort="descending">{{ __('Kills') }}</th>
                        <th scope="col">{{ __('Kill%') }}</th>
                        <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                        <th scope="col" class="is-num">{{ __('Hpk') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($weapons as $w)
                        @php $img = 'hlstatsimg/games/' . $realgame . '/weapons/' . strtolower($w->weapon) . '.png'; @endphp
                        <tr>
                            <td data-label="">
                                @if(is_file(public_path($img)))
                                    <img src="{{ asset($img) }}" alt="{{ $w->weapon_name }}" style="height:20px; max-width:60px; object-fit:contain;" loading="lazy">
                                @endif
                            </td>
                            <td data-primary><a href="{{ route('weapons.show', [$w->weapon, 'game' => $game]) }}" class="hlx-link">{{ $w->weapon_name }}</a></td>
                            <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($w->kills) }}</strong></td>
                            <td data-label="{{ __('Kill%') }}">
                                <span class="hlx-row" style="flex-wrap:nowrap; gap:8px; justify-content:flex-end;">
                                    <span class="hlx-progress" style="width:60px;" aria-hidden="true"><span class="hlx-progress__bar" style="display:block; width:{{ min(100, $w->kpercent) }}%;"></span></span>
                                    <span class="hlx-num hlx-muted" style="font-size:var(--font-size-xs); min-width:44px; text-align:right;">{{ format_number($w->kpercent, 1) }}%</span>
                                </span>
                            </td>
                            <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($w->headshots) }}</td>
                            <td data-label="{{ __('Hpk') }}" class="is-num hlx-muted">{{ format_number($w->hpk, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{-- ============ MAPS ============ --}}
    <section class="hlx-card" id="clan-panel-maps" role="tabpanel" aria-labelledby="clan-tab-maps" x-show="tab === 'maps'" x-cloak>
        <div class="hlx-card__header">
            <h2 class="hlx-card__title"><x-ui.icon name="map" /> {{ __('Maps') }}</h2>
        </div>
        @if($maps->isEmpty())
            <div class="hlx-empty">{{ __('No data.') }}</div>
        @else
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Map') }}</th>
                        <th scope="col" class="is-num" aria-sort="descending">{{ __('Kills') }}</th>
                        <th scope="col">{{ __('Kill%') }}</th>
                        <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                        <th scope="col" class="is-num">{{ __('K:D') }}</th>
                        <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                        <th scope="col" class="is-num">{{ __('Hpk') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($maps as $m)
                        <tr>
                            <td data-primary><a href="{{ route('maps.show', [$m->map, 'game' => $game]) }}" class="hlx-link">{{ $m->map }}</a></td>
                            <td data-label="{{ __('Kills') }}" class="is-num"><strong>{{ format_number($m->kills) }}</strong></td>
                            <td data-label="{{ __('Kill%') }}">
                                <span class="hlx-row" style="flex-wrap:nowrap; gap:8px; justify-content:flex-end;">
                                    <span class="hlx-progress" style="width:60px;" aria-hidden="true"><span class="hlx-progress__bar" style="display:block; width:{{ min(100, $m->kpercent) }}%;"></span></span>
                                    <span class="hlx-num hlx-muted" style="font-size:var(--font-size-xs); min-width:44px; text-align:right;">{{ format_number($m->kpercent, 1) }}%</span>
                                </span>
                            </td>
                            <td data-label="{{ __('Deaths') }}" class="is-num">{{ format_number($m->deaths) }}</td>
                            <td data-label="{{ __('K:D') }}" class="is-num">{{ format_number($m->kd, 2) }}</td>
                            <td data-label="{{ __('Headshots') }}" class="is-num">{{ format_number($m->headshots) }}</td>
                            <td data-label="{{ __('Hpk') }}" class="is-num hlx-muted">{{ format_number($m->hpk, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{-- ============ TEAMS ============ --}}
    <section class="hlx-card" id="clan-panel-teams" role="tabpanel" aria-labelledby="clan-tab-teams" x-show="tab === 'teams'" x-cloak>
        <div class="hlx-card__header">
            <h2 class="hlx-card__title"><x-ui.icon name="flag" /> {{ __('Teams') }}</h2>
        </div>
        @if($teams->isEmpty())
            <div class="hlx-empty">{{ __('No data.') }}</div>
        @else
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Team') }}</th>
                        <th scope="col" class="is-num" aria-sort="descending">{{ __('Joined') }}</th>
                        <th scope="col">{{ __('%') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($teams as $t)
                        <tr>
                            <td data-primary>{{ $t->name ?: '—' }}</td>
                            <td data-label="{{ __('Joined') }}" class="is-num">{{ format_number($t->teamcount) }}</td>
                            <td data-label="{{ __('%') }}">
                                <span class="hlx-row" style="flex-wrap:nowrap; gap:8px; justify-content:flex-end;">
                                    <span class="hlx-progress" style="width:80px;" aria-hidden="true"><span class="hlx-progress__bar" style="display:block; width:{{ min(100, $t->percent) }}%;"></span></span>
                                    <span class="hlx-num hlx-muted" style="font-size:var(--font-size-xs); min-width:44px; text-align:right;">{{ format_number($t->percent, 1) }}%</span>
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

    {{-- ============ ACTIONS ============ --}}
    <section class="hlx-card" id="clan-panel-actions" role="tabpanel" aria-labelledby="clan-tab-actions" x-show="tab === 'actions'" x-cloak>
        <div class="hlx-card__header">
            <h2 class="hlx-card__title"><x-ui.icon name="target" /> {{ __('Actions') }}</h2>
        </div>
        @if(empty($actions))
            <div class="hlx-empty">{{ __('No data.') }}</div>
        @else
            <table class="hlx-table hlx-table--stack">
                <thead>
                    <tr>
                        <th scope="col">{{ __('Action') }}</th>
                        <th scope="col" class="is-num" aria-sort="descending">{{ __('Achieved') }}</th>
                        <th scope="col" class="is-num">{{ __('Points Bonus') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($actions as $a)
                        <tr>
                            <td data-primary class="is-wrap"><a href="{{ route('actions.show', $a->action_id) . '?game=' . urlencode($game) }}" class="hlx-link">{{ $a->description }}</a></td>
                            <td data-label="{{ __('Achieved') }}" class="is-num">{{ format_number($a->obj_count) }}</td>
                            <td data-label="{{ __('Points Bonus') }}" class="is-num">{{ format_number($a->obj_bonus ?? 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>

</div>

</x-layouts.app>
