<x-layouts.app
    :title="($player->lastName ?? __('Player')) . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Players' => route('players.index', ['game' => $player->game]), $player->lastName => null]"
    :gameNav="$player->game"
    activeTab="players">

<x-slot:head>
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Person',
    'name' => $player->lastName,
    'url' => route('players.show', $player->playerId),
    'description' => $player->fullName ?: null,
    'sameAs' => $steamId64 ? ['https://steamcommunity.com/profiles/' . $steamId64] : null,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}</script>
</x-slot:head>

@php
    $connectionStr = format_duration($player->connection_time);

    // Computed stats
    $kpm = $player->connection_time > 0
        ? format_number($player->kills / ($player->connection_time / 60), 2)
        : '-';
    $kpd = $player->deaths > 0
        ? format_number($player->kills / $player->deaths, 2)
        : format_number((float) $player->kills, 2);
    $hpk = $player->kills > 0
        ? format_number($player->headshots / $player->kills, 2)
        : '-';
    $spk = ($player->kills > 0 && $player->shots > 0)
        ? format_number($player->shots / $player->kills, 2)
        : '-';
    $acc = $player->shots > 0
        ? format_number($player->hits / $player->shots * 100, 1) . '%'
        : '-';

    // Date formatting - createdate/last_event are Unix timestamps stored directly on the player record
    $firstConnectFmt = (int)($player->createdate ?? 0) > 0
        ? \Carbon\Carbon::createFromTimestamp((int)$player->createdate)->isoFormat('LLL')
        : '-';
    $lastConnectFmt = (int)($player->last_event ?? 0) > 0
        ? \Carbon\Carbon::createFromTimestamp((int)$player->last_event)->isoFormat('LLL')
        : '-';
    $lastConnectAgo = (int)($player->last_event ?? 0) > 0
        ? \Carbon\Carbon::createFromTimestamp((int)$player->last_event)->diffForHumans()
        : null;

    // Favorites from top lists
    $favMap    = $topMaps->first()?->map    ?? '-';
    $favWeaponName = $topWeapons->first()?->name ?? $topWeapons->first()?->code ?? '-';
    $favWeaponCode = $topWeapons->first()?->code ?? null;
    $favWeapon = $favWeaponName;

    // Rank display
    $rankName = $player->hideranking ? __('Not active') : ($rank?->rankName ?? __('Not active'));

    $activityVal = max(0, min(100, (int) $player->activity));
    $otherAliases = $aliases->pluck('name')->reject(fn ($n) => $n === $player->lastName)->unique()->take(5);

    $tabs = [
        'general'   => __('General'),
        'actions'   => __('Teams & Actions'),
        'weapons'   => __('Weapons'),
        'maps'      => __('Maps & Servers'),
        'killstats' => __('Killstats'),
    ];
@endphp

{{-- ============================================================
     PROFILE HEADER
     ============================================================ --}}
<section class="hlx-card hlx-reveal" style="margin-bottom:var(--card-gap);" aria-labelledby="player-name">
    <div class="hlx-card__body">
        <div class="flex flex-wrap items-start gap-4">
            @if($avatar)
                <img src="{{ $avatar }}" alt="{{ $player->lastName }}" class="hlx-avatar hlx-avatar--lg" width="72" height="72">
            @else
                {{-- First letter or digit: names often start with clan-tag punctuation --}}
                <span class="hlx-avatar hlx-avatar--lg" aria-hidden="true">@if(preg_match('/[\p{L}\p{N}]/u', (string) $player->lastName, $initial)){{ mb_strtoupper($initial[0]) }}@else<x-ui.icon name="user" size="28" />@endif</span>
            @endif

            <div class="min-w-0 flex-1">
                <h1 id="player-name" class="hlx-page-title hlx-row" style="margin:0;">
                    <x-ui.flag :code="$player->flag ?? ''" />
                    <span class="hlx-truncate">{{ $player->lastName }}</span>
                </h1>

                <div class="hlx-row" style="margin-top:8px; flex-wrap:wrap;">
                    <span @class(['hlx-badge', 'hlx-badge--success' => $isOnline])>
                        <span @class(['hlx-status-dot', 'hlx-status-online' => $isOnline, 'hlx-status-offline' => !$isOnline])></span>
                        {{ __('Status:') }} {{ $isOnline ? __('online') : __('offline') }}
                    </span>
                    <span @class(['hlx-badge', 'hlx-badge--error' => $isBanned, 'hlx-badge--success' => !$isBanned])>
                        {{ __('Karma:') }} {{ $isBanned ? __('Banned') : __('In good standing') }}
                    </span>
                    <span class="hlx-badge hlx-badge--accent">
                        @if($rank && !$player->hideranking)
                            <img src="{{ asset('hlstatsimg/ranks/' . $rank->image . '.png') }}" alt="" width="16" height="16">
                        @endif
                        {{ $rankName }}
                    </span>
                    @if($player->clanRelation)
                        <a href="{{ route('clans.show', $player->clanRelation->clanId) }}" class="hlx-badge">
                            <x-ui.icon name="shield" /> {{ $player->clanRelation->tag }}
                        </a>
                    @endif
                </div>

                <div class="hlx-list__meta hlx-row" style="margin-top:8px; flex-wrap:wrap; column-gap:16px;">
                    @if($player->city || $player->country)
                        <span>
                            <x-ui.icon name="globe" /> {{ __('Location:') }}
                            @if($player->city)<span class="hlx-text">{{ $player->city }}</span>@endif{{ $player->city && $player->country ? ',' : '' }}
                            @if($player->country)<a href="{{ route('players.index', ['game' => $player->game]) }}" class="hlx-link">{{ $player->country }}</a>@endif
                        </span>
                    @endif
                    @if($steamUniqueId)
                        @php
                            $displaySteamId = preg_match('/^STEAM_\d+:/', $steamUniqueId)
                                ? $steamUniqueId
                                : 'STEAM_0:' . $steamUniqueId;
                        @endphp
                        <span>
                            {{ __('Steam:') }}
                            @if($steamId64)
                                <a href="https://steamcommunity.com/profiles/{{ $steamId64 }}" target="_blank" rel="noopener noreferrer" class="hlx-link hlx-mono">{{ $displaySteamId }} <x-ui.icon name="external" /></a>
                            @else
                                <span class="hlx-text hlx-mono">{{ $displaySteamId }}</span>
                            @endif
                        </span>
                    @endif
                    <span>
                        <x-ui.icon name="clock" /> {{ __('Last Connect:') }}
                        <span class="hlx-text" @if($lastConnectAgo) data-tooltip="{{ $lastConnectFmt }}" @endif>{{ $lastConnectAgo ?? $lastConnectFmt }}</span>
                    </span>
                </div>

                @if($otherAliases->isNotEmpty())
                    <div class="hlx-row" style="margin-top:8px; flex-wrap:wrap; font-size:var(--font-size-sm);">
                        <span class="hlx-muted">{{ __('Aliases') }}:</span>
                        @foreach($otherAliases as $aliasName)
                            <span class="hlx-badge">{{ $aliasName }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="hlx-card__footer hlx-row" style="flex-wrap:wrap; justify-content:space-between;">
        <nav class="hlx-row" style="flex-wrap:wrap;" aria-label="{{ __('History:') }}">
            <span class="hlx-muted">{{ __('History') }}</span>
            <a href="{{ route('players.events', $player->playerId) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="activity" /> {{ __('Events') }}</a>
            <a href="{{ route('players.sessions', $player->playerId) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="clock" /> {{ __('Sessions') }}</a>
            <a href="{{ route('players.awards', $player->playerId) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="trophy" /> {{ __('Awards') }} ({{ $awardsCount }})</a>
            <a href="{{ route('players.chat', $player->playerId) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="chat" /> {{ __('Chat') }}</a>
        </nav>
        <a href="{{ route('players.index', ['game' => $player->game, 'search' => $player->lastName]) }}" class="hlx-link" style="font-size:var(--font-size-sm);">
            <x-ui.icon name="search" /> {{ __('Find other players with the same name') }}
        </a>
    </div>
</section>

{{-- ============================================================
     KEY FIGURES
     ============================================================ --}}
<section class="hlx-grid hlx-grid--stats hlx-grid--stats4" aria-label="{{ __('Statistics Summary') }}" style="margin-bottom:var(--card-gap);">
    @foreach([
        ['icon' => 'star',      'value' => (int) $player->skill,     'label' => __('Points'),   'hint' => $rankName],
        ['icon' => 'crosshair', 'value' => (int) $player->kills,     'label' => __('Kills'),    'hint' => __('Kills per Minute') . ': ' . $kpm],
        ['icon' => 'skull',     'value' => (int) $player->deaths,    'label' => __('Deaths'),   'hint' => __('Suicides') . ': ' . format_number($player->suicides)],
        ['icon' => 'target',    'value' => (int) $player->headshots, 'label' => __('Headshots'),'hint' => __('Headshots per Kill') . ': ' . $hpk],
    ] as $stat)
        <div class="hlx-stat hlx-reveal">
            <span class="hlx-stat__icon"><x-ui.icon :name="$stat['icon']" /></span>
            <div class="min-w-0">
                <div class="hlx-stat__value" x-data="hlxCount({{ $stat['value'] }})">{{ format_number($stat['value']) }}</div>
                <div class="hlx-stat__label">{{ $stat['label'] }}</div>
                <div class="hlx-stat__hint">{{ $stat['hint'] }}</div>
            </div>
        </div>
    @endforeach
    <div class="hlx-stat hlx-reveal">
        <span class="hlx-stat__icon"><x-ui.icon name="chart" /></span>
        <div class="min-w-0">
            <div class="hlx-stat__value">{{ $kpd }}</div>
            <div class="hlx-stat__label">{{ __('K/D') }}</div>
            <div class="hlx-stat__hint">{{ __('Kills per Death') }}</div>
        </div>
    </div>
    <div class="hlx-stat hlx-reveal">
        <span class="hlx-stat__icon"><x-ui.icon name="target" /></span>
        <div class="min-w-0">
            <div class="hlx-stat__value">{{ $acc }}</div>
            <div class="hlx-stat__label">{{ __('Weapon Accuracy') }}</div>
            <div class="hlx-stat__hint">{{ __('Shots per Kill') }}: {{ $spk }}</div>
        </div>
    </div>
    <div class="hlx-stat hlx-reveal">
        <span class="hlx-stat__icon"><x-ui.icon name="clock" /></span>
        <div class="min-w-0">
            <div class="hlx-stat__value">{{ $connectionStr }}</div>
            <div class="hlx-stat__label">{{ __('Connection Time') }}</div>
        </div>
    </div>
    <div class="hlx-stat hlx-reveal">
        <span class="hlx-stat__icon"><x-ui.icon name="activity" /></span>
        <div class="min-w-0 flex-1">
            <div class="hlx-stat__value">{{ $activityVal }}%</div>
            <div class="hlx-stat__label">{{ __('Activity') }}</div>
            <div class="hlx-progress" role="progressbar" aria-label="{{ __('Activity') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $activityVal }}" style="margin-top:6px;">
                <div class="hlx-progress__bar" style="width:{{ $activityVal }}%;"></div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     DETAILED SECTIONS (tabs)
     ============================================================ --}}
<div x-data="{ tab: 'general' }">

    <div class="hlx-tabs" role="tablist" aria-label="{{ __('Player Profile') }}" style="margin-bottom:var(--card-gap);">
        @foreach($tabs as $key => $label)
            <button type="button" role="tab" class="hlx-tab" id="player-tab-{{ $key }}" aria-controls="player-panel-{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    :aria-selected="(tab === '{{ $key }}').toString()"
                    x-on:click="tab = '{{ $key }}'">{{ $label }}</button>
        @endforeach
    </div>

    {{-- ============================================================
         GENERAL TAB
         ============================================================ --}}
    <div x-show="tab==='general'" id="player-panel-general" role="tabpanel" aria-labelledby="player-tab-general" class="hlx-stack">

        <div class="hlx-grid hlx-grid--2">
            {{-- Left column: profile + hitbox, beside the summary --}}
            <div class="hlx-stack">
                {{-- Player Profile --}}
                <section class="hlx-card" aria-labelledby="player-profile">
                    <div class="hlx-card__header">
                        <h2 id="player-profile" class="hlx-card__title"><x-ui.icon name="user" /> {{ __('Player Profile') }}</h2>
                    </div>
                    <div class="hlx-table-wrap">
                        <table class="hlx-table hlx-table--kv">
                            <tbody>
                                <tr>
                                    <th scope="row" class="hlx-muted" style="width:44%;">{{ __('Member Since') }}</th>
                                    <td>{{ __('Private') }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Member of Clan') }}</th>
                                    <td>
                                        @if($player->clanRelation)
                                            <a href="{{ route('clans.show', $player->clanRelation->clanId) }}" class="hlx-link">{{ $player->clanRelation->tag }}</a>
                                        @else
                                            {{ __('(None)') }}
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Real Name') }}</th>
                                    <td class="is-wrap">
                                        @if($player->fullName)
                                            {{ $player->fullName }}
                                        @else
                                            <em class="hlx-muted">{{ __('(Not Specified)') }}</em>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('E-mail Address') }}</th>
                                    <td class="is-wrap">
                                        @if($player->email)
                                            {{ $player->email }}
                                        @else
                                            <em class="hlx-muted">{{ __('(Not Specified)') }}</em>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Home Page') }}</th>
                                    <td class="is-wrap">
                                        @if($player->homepage)
                                            <a href="{{ $player->homepage }}" target="_blank" rel="noopener noreferrer" class="hlx-link">{{ $player->homepage }}</a>
                                        @else
                                            <em class="hlx-muted">{{ __('(Not Specified)') }}</em>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('First Connect') }}</th>
                                    <td>{{ $firstConnectFmt }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Last Connect') }}</th>
                                    <td>{{ $lastConnectFmt }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Total Connection Time') }}</th>
                                    <td>{{ $connectionStr }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Last Ping') }}</th>
                                    <td>{{ ($livePing ?? 0) > 0 ? $livePing . ' ms' : '-' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Favorite Server') }}</th>
                                    <td class="is-wrap">{{ $favoriteServer?->server_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Favorite Map') }}</th>
                                    <td>{{ $favMap }}</td>
                                </tr>
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ __('Favorite Weapon') }}</th>
                                    <td>
                                        @if($favWeaponCode)
                                            @php $fwImg = 'hlstatsimg/games/' . $realgame . '/weapons/' . strtolower($favWeaponCode) . '.png'; @endphp
                                            <a href="{{ route('weapons.show', [$favWeaponCode, 'game' => $player->game]) }}" class="hlx-link">
                                                <img src="{{ asset($fwImg) }}" alt="{{ $favWeaponName }}" style="height:32px; width:auto; max-width:110px; object-fit:contain;"
                                                     onerror="this.replaceWith(this.alt)">
                                            </a>
                                        @else
                                            {{ $favWeapon }}
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Hitbox: hits per body part (hlstats_Events_Statsme2) --}}
                @php
                    $hbTotal = array_sum($hitbox);
                    $hbMax   = max(1, max($hitbox));
                    $hbPct   = fn ($k) => $hbTotal ? round(100 * $hitbox[$k] / $hbTotal, 1) : 0;
                    // Silhouette faces the viewer: the player's left side is drawn on the right.
                    $hbZones = [
                        'head'     => ['label' => __('Head'),      'shape' => '<circle cx="100" cy="40" r="26"', 'tx' => 100, 'ty' => 44],
                        'chest'    => ['label' => __('Chest'),     'shape' => '<rect x="68" y="72" width="64" height="72" rx="10"', 'tx' => 100, 'ty' => 112],
                        'stomach'  => ['label' => __('Stomach'),   'shape' => '<rect x="70" y="148" width="60" height="52" rx="8"', 'tx' => 100, 'ty' => 178],
                        'rightarm' => ['label' => __('Right arm'), 'shape' => '<rect x="32" y="76" width="32" height="124" rx="14"', 'tx' => 48, 'ty' => 142],
                        'leftarm'  => ['label' => __('Left arm'),  'shape' => '<rect x="136" y="76" width="32" height="124" rx="14"', 'tx' => 152, 'ty' => 142],
                        'rightleg' => ['label' => __('Right leg'), 'shape' => '<rect x="70" y="204" width="28" height="150" rx="12"', 'tx' => 84, 'ty' => 282],
                        'leftleg'  => ['label' => __('Left leg'),  'shape' => '<rect x="102" y="204" width="28" height="150" rx="12"', 'tx' => 116, 'ty' => 282],
                    ];
                @endphp
                <section class="hlx-card" aria-labelledby="player-hitbox">
                    <div class="hlx-card__header">
                        <h2 id="player-hitbox" class="hlx-card__title"><x-ui.icon name="crosshair" /> {{ __('Hitbox') }}</h2>
                    </div>
                    @if($hbTotal === 0)
                        <div class="hlx-card__body hlx-muted">{{ __('No data') }}</div>
                    @else
                        <div class="hlx-card__body hlx-row" style="flex-wrap:wrap; gap:var(--card-gap); align-items:center; justify-content:center;">
                            <svg viewBox="0 0 200 360" width="180" role="img" aria-label="{{ __('Hitbox') }}" style="color:var(--text-primary); flex:none;">
                                @foreach($hbZones as $k => $z)
                                    {{-- Intensity scales with the most-hit zone so the hottest spot is always fully coloured. --}}
                                    <g fill="var(--accent-primary)" fill-opacity="{{ round(0.15 + 0.85 * $hitbox[$k] / $hbMax, 2) }}" stroke="var(--border)">
                                        <title>{{ $z['label'] }} : {{ format_number($hitbox[$k]) }} ({{ $hbPct($k) }} %)</title>
                                        {!! $z['shape'] !!} />
                                    </g>
                                    <text x="{{ $z['tx'] }}" y="{{ $z['ty'] }}" text-anchor="middle" font-size="11" font-weight="600" fill="currentColor" pointer-events="none">{{ round($hbPct($k)) }}%</text>
                                @endforeach
                            </svg>
                            <div class="hlx-table-wrap" style="flex:1; min-width:220px; max-width:420px;">
                                <table class="hlx-table hlx-table--kv">
                                    <tbody>
                                        @foreach($hbZones as $k => $z)
                                            <tr>
                                                <th scope="row" class="hlx-muted" style="width:44%;">{{ $z['label'] }}</th>
                                                <td>{{ format_number($hitbox[$k]) }} <span class="hlx-muted">({{ $hbPct($k) }} %)</span></td>
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <th scope="row" class="hlx-muted">{{ __('Total') }}</th>
                                            <td><strong>{{ format_number($hbTotal) }}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </section>
            </div>

            {{-- Statistics Summary --}}
            <section class="hlx-card" aria-labelledby="player-summary">
                <div class="hlx-card__header">
                    <h2 id="player-summary" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('Statistics Summary') }}</h2>
                </div>
                <div class="hlx-table-wrap">
                    <table class="hlx-table hlx-table--kv">
                        <tbody>
                            <tr>
                                <th scope="row" class="hlx-muted" style="width:44%;">{{ __('Activity') }}</th>
                                <td>
                                    <div class="hlx-row" style="flex-wrap:nowrap;">
                                        <div class="hlx-progress flex-1" role="progressbar" aria-label="{{ __('Activity') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $activityVal }}">
                                            <div class="hlx-progress__bar" style="width:{{ $activityVal }}%;"></div>
                                        </div>
                                        <span class="hlx-num">{{ $activityVal }}%</span>
                                    </div>
                                </td>
                            </tr>
                            @foreach([
                                __('Points')               => ['val' => format_number($player->skill),        'bold' => true],
                                __('Rank')                 => ['val' => $rankName,                             'bold' => true],
                                __('Kills per Minute')     => ['val' => $kpm,                                  'bold' => false],
                                __('Kills per Death')      => ['val' => $kpd,                                  'bold' => false],
                                __('Headshots per Kill')   => ['val' => $hpk,                                  'bold' => false],
                                __('Shots per Kill')       => ['val' => $spk,                                  'bold' => false],
                                __('Weapon Accuracy')      => ['val' => $acc,                                  'bold' => false],
                                __('Headshots')            => ['val' => format_number($player->headshots),     'bold' => false],
                                __('Kills')                => ['val' => format_number($player->kills),         'bold' => false],
                                __('Deaths')               => ['val' => format_number($player->deaths),        'bold' => false],
                                __('Longest Kill Streak')  => ['val' => format_number($player->kill_streak),   'bold' => false],
                                __('Longest Death Streak') => ['val' => format_number($player->death_streak),  'bold' => false],
                                __('Suicides')             => ['val' => format_number($player->suicides),      'bold' => false],
                                __('Teammate Kills')       => ['val' => format_number($player->teamkills),     'bold' => false],
                            ] as $label => $row)
                                <tr>
                                    <th scope="row" class="hlx-muted">{{ $label }}</th>
                                    <td class="hlx-num">@if($row['bold'])<strong>{{ $row['val'] }}</strong>@else{{ $row['val'] }}@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- MISCELLANEOUS STATISTICS --}}
        <h2 class="hlx-section-title">{{ __('Miscellaneous Statistics') }}</h2>

        <div class="hlx-grid hlx-grid--2">
            {{-- Player Trend --}}
            <section class="hlx-card" aria-labelledby="player-trend">
                <div class="hlx-card__header">
                    <h3 id="player-trend" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('Player Trend') }}</h3>
                </div>
                <div class="hlx-card__body">
                    @if(!empty($chartData))
                        <x-charts.skill-chart :canvasId="'miscSkillChart'" :labels="$chartLabels" :data="$chartData" height="160px" />
                    @else
                        <div class="hlx-empty">{{ __('No trend data available.') }}</div>
                    @endif
                </div>
            </section>

            {{-- Forum Signature --}}
            <section class="hlx-card" aria-labelledby="player-signature">
                @php
                    $profileUrl = route('players.show', $player->playerId);
                    $sigUrl     = route('players.signature', $player->playerId);
                    $bbCode     = '[url=' . $profileUrl . '][img]' . $sigUrl . '[/img][/url]';
                @endphp
                <div class="hlx-card__header">
                    <h3 id="player-signature" class="hlx-card__title"><x-ui.icon name="external" /> {{ __('Forum Signature') }}</h3>
                </div>
                <div class="hlx-card__body hlx-stack">
                    <img src="{{ $sigUrl }}" alt="{{ __('Forum Signature') }}" width="400" height="75" loading="lazy"
                         style="max-width:100%; height:auto; border:1px solid var(--border); border-radius:var(--border-radius-sm);">
                    <label class="hlx-label" for="player-bbcode">{{ __('Use this code in your forum signature:') }}</label>
                    <textarea id="player-bbcode" class="hlx-input hlx-mono" readonly x-data x-on:click="$el.select()"
                              style="width:100%; height:auto; min-height:56px; resize:vertical; font-size:var(--font-size-xs);">{{ $bbCode }}</textarea>
                </div>
            </section>

            {{-- Ranks --}}
            <section class="hlx-card" aria-labelledby="player-ranks">
                <div class="hlx-card__header">
                    <h3 id="player-ranks" class="hlx-card__title"><x-ui.icon name="trophy" /> {{ __('Ranks') }}</h3>
                </div>
                <div class="hlx-card__body hlx-stack">
                    <div>{{ __('Current rank:') }} <strong class="hlx-text">{{ $rankName }}</strong></div>
                    @if($rank)
                        <div class="flex justify-center">
                            <img src="{{ asset('hlstatsimg/ranks/' . $rank->image . '.png') }}"
                                 alt="{{ $rank->rankName }}" title="{{ $rank->rankName }}"
                                 width="48" height="48"
                                 style="border:2px solid var(--accent-primary); border-radius:var(--border-radius-sm);">
                        </div>
                    @endif
                    @if($nextRank)
                        @php
                            $killsNeeded = $nextRank->minKills - $player->kills;
                            $rangeTotal  = $nextRank->minKills - ($rank?->minKills ?? 0);
                            $progress    = $rangeTotal > 0 ? min(100, round(($player->kills - ($rank?->minKills ?? 0)) / $rangeTotal * 100)) : 100;
                        @endphp
                        <div class="hlx-row" style="flex-wrap:nowrap;">
                            <div class="hlx-progress flex-1" role="progressbar" aria-label="{{ __('Kills needed:') }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $progress }}">
                                <div class="hlx-progress__bar" style="width:{{ $progress }}%;"></div>
                            </div>
                            <span class="hlx-muted" style="font-size:var(--font-size-sm); white-space:nowrap;">
                                {{ __('Kills needed:') }} {{ format_number($killsNeeded) }} ({{ $progress }}%)
                            </span>
                        </div>
                    @else
                        <div class="hlx-badge hlx-badge--success">{{ __('Maximum rank achieved!') }}</div>
                    @endif
                </div>
            </section>

            {{-- Rank History --}}
            <section class="hlx-card" aria-labelledby="player-rank-history">
                <div class="hlx-card__header">
                    <h3 id="player-rank-history" class="hlx-card__title"><x-ui.icon name="clock" /> {{ __('Rank History') }}</h3>
                </div>
                @if($rankHistory->isEmpty())
                    <div class="hlx-empty">{{ __('No history data.') }}</div>
                @else
                    @php
                        $prevRankName = null;
                        $transitions  = [];
                        foreach ($rankHistory as $day) {
                            $dayRank = $allRanks->filter(fn($r) => $r->minKills <= $day->kills)->last();
                            $rName   = $dayRank?->rankName ?? '-';
                            if ($rName !== $prevRankName) {
                                $transitions[] = ['date' => $day->eventTime, 'rankName' => $rName, 'image' => $dayRank?->image ?? ''];
                                $prevRankName   = $rName;
                            }
                        }
                    @endphp
                    @if(empty($transitions))
                        <div class="hlx-empty">{{ __('No rank changes recorded.') }}</div>
                    @else
                        <ul class="hlx-list">
                            @foreach($transitions as $t)
                                <li class="hlx-list__item">
                                    @if($t['image'])
                                        <img src="{{ asset('hlstatsimg/ranks/' . $t['image'] . '.png') }}" alt="" width="20" height="20">
                                    @endif
                                    <div class="hlx-list__main">
                                        <div class="hlx-list__title">{{ $t['rankName'] }}</div>
                                        <div class="hlx-list__meta">{{ \Carbon\Carbon::parse($t['date'])->isoFormat('LL') }}</div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            </section>
        </div>

        {{-- Awards --}}
        <section class="hlx-card" aria-labelledby="player-awards">
            <div class="hlx-card__header">
                <h3 id="player-awards" class="hlx-card__title"><x-ui.icon name="star" /> {{ __('Awards') }}</h3>
            </div>
            <div class="hlx-card__body">
                <div class="hlx-grid hlx-grid--2">
                    <div>
                        <h4 class="hlx-label" style="margin-bottom:8px;">{{ __('Ribbons') }}</h4>
                        @if($ribbons->isEmpty())
                            <div class="hlx-muted">{{ __('No ribbons earned.') }}</div>
                        @else
                            <div class="flex flex-wrap gap-1">
                                @foreach($ribbons as $ribbon)
                                    <img src="{{ asset('hlstatsimg/games/' . $realgame . '/ribbons/' . $ribbon->image) }}"
                                         alt="{{ $ribbon->ribbonName }}" title="{{ $ribbon->ribbonName }}" data-tooltip="{{ $ribbon->ribbonName }}"
                                         width="48" height="48" style="cursor:help;"
                                         onerror="this.onerror=()=>this.remove();this.src='{{ asset('hlstatsimg/noimage.gif') }}'">
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="hlx-label" style="margin-bottom:8px;">{{ __('Global Awards') }}</h4>
                        @if($playerGlobalAwards->isEmpty())
                            <div class="hlx-muted">{{ __('No global awards.') }}</div>
                        @else
                            <div class="hlx-table-wrap">
                                <table class="hlx-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">{{ __('Award') }}</th>
                                            <th scope="col" class="is-num">{{ __('Count') }}</th>
                                            <th scope="col">{{ __('Date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($playerGlobalAwards->take(10) as $aw)
                                            <tr>
                                                <td class="is-wrap">{{ $aw->name }}</td>
                                                <td class="is-num">{{ format_number($aw->count) }}</td>
                                                <td class="hlx-muted">{{ $aw->awardTime ? \Carbon\Carbon::parse($aw->awardTime)->isoFormat('ll') : '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if($playerGlobalAwards->count() > 10)
                                <a href="{{ route('players.awards', $player->playerId) }}" class="hlx-link" style="display:inline-block; margin-top:8px; font-size:var(--font-size-sm);">{{ __('View all awards') }} ({{ $playerGlobalAwards->count() }})</a>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Aliases --}}
        <section class="hlx-card" aria-labelledby="player-aliases">
            <div class="hlx-card__header">
                <h3 id="player-aliases" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Aliases') }}</h3>
            </div>
            @if($aliases->isEmpty())
                <div class="hlx-empty">{{ __('No alias data.') }}</div>
            @else
                @php $totalKills = max(1, $aliases->sum('kills')); @endphp
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Name') }}</th>
                                <th scope="col">{{ __('Time') }}</th>
                                <th scope="col">{{ __('Last Seen') }}</th>
                                <th scope="col" class="is-num">{{ __('Kills') }}</th>
                                <th scope="col" class="is-num">{{ __('Deaths') }}</th>
                                <th scope="col" class="is-num">{{ __('K:D') }}</th>
                                <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                                <th scope="col" class="is-num">HpK</th>
                                <th scope="col" class="is-num">{{ __('Suicides') }}</th>
                                <th scope="col" class="is-num">{{ __('Activity') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($aliases as $i => $alias)
                                @php
                                    $aliasTime = format_duration($alias->connection_time);
                                    $aliasKpd  = (int)$alias->deaths > 0 ? format_number($alias->kills / $alias->deaths, 2) : format_number((float)$alias->kills, 2);
                                    $aliasHpk  = (int)$alias->kills > 0 ? format_number($alias->headshots / $alias->kills, 2) : '-';
                                    $aliasAct  = format_number($alias->kills / $totalKills * 100, 1) . '%';
                                @endphp
                                <tr>
                                    <td class="hlx-muted">{{ $i + 1 }}</td>
                                    <td><strong class="hlx-text">{{ $alias->name }}</strong></td>
                                    <td class="hlx-muted">{{ $aliasTime }}</td>
                                    <td class="hlx-muted">{{ $alias->lastuse ? \Carbon\Carbon::parse($alias->lastuse)->isoFormat('lll') : '-' }}</td>
                                    <td class="is-num">{{ format_number($alias->kills) }}</td>
                                    <td class="is-num">{{ format_number($alias->deaths) }}</td>
                                    <td class="is-num">{{ $aliasKpd }}</td>
                                    <td class="is-num">{{ format_number($alias->headshots) }}</td>
                                    <td class="is-num">{{ $aliasHpk }}</td>
                                    <td class="is-num">{{ format_number($alias->suicides) }}</td>
                                    <td class="is-num">{{ $aliasAct }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

    </div>{{-- end General tab --}}

    {{-- ============================================================
         TEAMS & ACTIONS TAB
         ============================================================ --}}
    <div x-show="tab==='actions'" x-cloak id="player-panel-actions" role="tabpanel" aria-labelledby="player-tab-actions" class="hlx-stack">

        {{-- Team Selection --}}
        @if($playerTeams->isNotEmpty())
            <section class="hlx-card" aria-labelledby="player-teams">
                <div class="hlx-card__header">
                    <h2 id="player-teams" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Team Selection') }}</h2>
                </div>
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Team') }}</th>
                                <th scope="col" class="is-num">{{ __('Joined') }}</th>
                                <th scope="col" class="is-num">%</th>
                                <th scope="col" style="width:35%;">{{ __('Ratio') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($playerTeams as $t)
                                <tr>
                                    <td>{{ $t->name }}</td>
                                    <td class="is-num">{{ format_number($t->teamcount) }}×</td>
                                    <td class="is-num hlx-muted">{{ format_number($t->percent, 1) }}%</td>
                                    <td>
                                        <div class="hlx-progress"><div class="hlx-progress__bar" style="width:{{ min(100, $t->percent) }}%;"></div></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        {{-- Player Actions --}}
        @if($playerActions->isNotEmpty())
            <section class="hlx-card" aria-labelledby="player-actions">
                <div class="hlx-card__header">
                    <h2 id="player-actions" class="hlx-card__title"><x-ui.icon name="flag" /> {{ __('Player Actions') }}</h2>
                </div>
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Action') }}</th>
                                <th scope="col" class="is-num">{{ __('Earned') }}</th>
                                <th scope="col" class="is-num">{{ __('Accumulated Points') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($playerActions as $a)
                                <tr>
                                    <td class="is-wrap">{{ $a->description }}</td>
                                    <td class="is-num">{{ format_number($a->obj_count) }}×</td>
                                    <td class="is-num">{{ format_number($a->obj_bonus) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        {{-- Player-Player Actions --}}
        @if($playerPlayerActions->isNotEmpty())
            <section class="hlx-card" aria-labelledby="player-pvp-actions">
                <div class="hlx-card__header">
                    <h2 id="player-pvp-actions" class="hlx-card__title"><x-ui.icon name="crosshair" /> {{ __('Player vs Player Actions') }}</h2>
                </div>
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">{{ __('Action') }}</th>
                                <th scope="col" class="is-num">{{ __('Earned Against') }}</th>
                                <th scope="col" class="is-num">{{ __('Accumulated Points') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($playerPlayerActions as $a)
                                <tr>
                                    <td class="is-wrap">{{ $a->description }}</td>
                                    <td class="is-num">{{ format_number($a->obj_count) }}×</td>
                                    <td class="is-num">{{ format_number($a->obj_bonus) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        @if($playerTeams->isEmpty() && $playerActions->isEmpty() && $playerPlayerActions->isEmpty())
            <div class="hlx-card"><div class="hlx-empty">{{ __('No team & action data available.') }}</div></div>
        @endif
    </div>

    {{-- ============================================================
         WEAPONS TAB
         ============================================================ --}}
    <div x-show="tab==='weapons'" x-cloak id="player-panel-weapons" role="tabpanel" aria-labelledby="player-tab-weapons">
        <section class="hlx-card" aria-labelledby="player-weapons">
            <div class="hlx-card__header">
                <h2 id="player-weapons" class="hlx-card__title"><x-ui.icon name="crosshair" /> {{ __('Weapons') }}</h2>
            </div>
            @if($topWeapons->isEmpty())
                <div class="hlx-empty">{{ __('No weapon data available.') }}</div>
            @else
                @php $maxKillPct = $topWeapons->max('kpercent') ?: 1; $maxHsPct = $topWeapons->max('hpercent'); @endphp
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Weapon') }}</th>
                                <th scope="col" class="is-num">{{ __('Modifier') }}</th>
                                <th scope="col" class="is-num">{{ __('Kills') }}</th>
                                <th scope="col" class="is-num">%</th>
                                <th scope="col" style="width:12%;">{{ __('Ratio') }}</th>
                                <th scope="col" class="is-num">{{ __('Headshots') }}</th>
                                <th scope="col" class="is-num">%</th>
                                <th scope="col" style="width:12%;">{{ __('Ratio') }}</th>
                                <th scope="col" class="is-num">{{ __('HS:K') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topWeapons as $i => $pw)
                                <tr>
                                    <td class="hlx-muted">{{ $i + 1 }}</td>
                                    <td style="white-space:nowrap;">
                                        @php $wImg = 'hlstatsimg/games/' . $realgame . '/weapons/' . strtolower($pw->code) . '.png'; @endphp
                                        <img src="{{ asset($wImg) }}" alt="" style="width:32px; height:32px; object-fit:contain; vertical-align:middle; margin-right:6px;" onerror="this.style.display='none'">
                                        <a href="{{ route('weapons.show', [$pw->code, 'game' => $player->game]) }}" class="hlx-link">{{ $pw->name ?? $pw->code }}</a>
                                    </td>
                                    <td class="is-num hlx-muted">{{ $pw->modifier }}</td>
                                    <td class="is-num">{{ format_number($pw->kills) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($pw->kpercent, 1) }}%</td>
                                    <td><div class="hlx-progress"><div class="hlx-progress__bar" style="width:{{ $maxKillPct > 0 ? min(100, round($pw->kpercent / $maxKillPct * 100)) : 0 }}%;"></div></div></td>
                                    <td class="is-num">{{ format_number($pw->headshots) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($pw->hpercent, 1) }}%</td>
                                    <td><div class="hlx-progress"><div class="hlx-progress__bar" style="background:var(--accent-secondary); width:{{ $maxHsPct > 0 ? min(100, round($pw->hpercent / $maxHsPct * 100)) : 0 }}%;"></div></div></td>
                                    <td class="is-num">{{ format_number($pw->hpk, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    {{-- ============================================================
         MAPS & SERVERS TAB
         ============================================================ --}}
    <div x-show="tab==='maps'" x-cloak id="player-panel-maps" role="tabpanel" aria-labelledby="player-tab-maps" class="hlx-stack">

        {{-- Maps --}}
        <section class="hlx-card" aria-labelledby="player-maps">
            <div class="hlx-card__header">
                <h2 id="player-maps" class="hlx-card__title"><x-ui.icon name="map" /> {{ __('Map Performance') }}</h2>
            </div>
            @if($topMaps->isEmpty())
                <div class="hlx-empty">{{ __('No map data available.') }}</div>
            @else
                @php $maxMapKillPct = $topMaps->max('kpercent') ?: 1; $maxMapDeathPct = $topMaps->max('dpercent') ?: 1; @endphp
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Map') }}</th>
                                <th scope="col" class="is-num">{{ __('Kills') }}</th><th scope="col" class="is-num">%</th><th scope="col" style="width:10%;">{{ __('Ratio') }}</th>
                                <th scope="col" class="is-num">{{ __('Deaths') }}</th><th scope="col" class="is-num">%</th><th scope="col" style="width:10%;">{{ __('Ratio') }}</th>
                                <th scope="col" class="is-num">{{ __('K:D') }}</th>
                                <th scope="col" class="is-num">{{ __('Headshots') }}</th><th scope="col" class="is-num">%</th>
                                <th scope="col" class="is-num">{{ __('HS:K') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topMaps as $i => $pm)
                                <tr>
                                    <td class="hlx-muted">{{ $i + 1 }}</td>
                                    <td>{{ $pm->map }}</td>
                                    <td class="is-num">{{ format_number($pm->kills) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($pm->kpercent, 1) }}%</td>
                                    <td><div class="hlx-progress"><div class="hlx-progress__bar" style="width:{{ $maxMapKillPct > 0 ? min(100, round($pm->kpercent / $maxMapKillPct * 100)) : 0 }}%;"></div></div></td>
                                    <td class="is-num">{{ format_number($pm->deaths) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($pm->dpercent, 1) }}%</td>
                                    <td><div class="hlx-progress"><div class="hlx-progress__bar" style="background:var(--status-error); width:{{ $maxMapDeathPct > 0 ? min(100, round($pm->dpercent / $maxMapDeathPct * 100)) : 0 }}%;"></div></div></td>
                                    <td class="is-num">{{ format_number($pm->kpd, 2) }}</td>
                                    <td class="is-num">{{ format_number($pm->headshots) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($pm->hpercent, 1) }}%</td>
                                    <td class="is-num">{{ format_number($pm->hpk, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Servers --}}
        @if($playerServers->isNotEmpty())
            @php $maxSrvKillPct = $playerServers->max('kpercent') ?: 1; @endphp
            <section class="hlx-card" aria-labelledby="player-servers">
                <div class="hlx-card__header">
                    <h2 id="player-servers" class="hlx-card__title"><x-ui.icon name="server" /> {{ __('Server Performance') }}</h2>
                </div>
                <div class="hlx-table-wrap">
                    <table class="hlx-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Server') }}</th>
                                <th scope="col" class="is-num">{{ __('Kills') }}</th><th scope="col" class="is-num">%</th><th scope="col" style="width:18%;">{{ __('Ratio') }}</th>
                                <th scope="col" class="is-num">{{ __('Deaths') }}</th><th scope="col" class="is-num">{{ __('K:D') }}</th>
                                <th scope="col" class="is-num">{{ __('Headshots') }}</th><th scope="col" class="is-num">{{ __('HS%') }}</th>
                                <th scope="col" class="is-num">{{ __('HS:K') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($playerServers as $i => $srv)
                                <tr>
                                    <td class="hlx-muted">{{ $i + 1 }}</td>
                                    <td>
                                        <span class="hlx-row" style="flex-wrap:nowrap;">
                                            <x-ui.game-logo :game="$realgame" :size="16" />
                                            {{ $srv->server }}
                                        </span>
                                    </td>
                                    <td class="is-num">{{ format_number($srv->kills) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($srv->kpercent, 1) }}%</td>
                                    <td><div class="hlx-progress"><div class="hlx-progress__bar" style="width:{{ $maxSrvKillPct > 0 ? min(100, round($srv->kpercent / $maxSrvKillPct * 100)) : 0 }}%;"></div></div></td>
                                    <td class="is-num">{{ format_number($srv->deaths) }}</td>
                                    <td class="is-num">{{ format_number($srv->kpd, 2) }}</td>
                                    <td class="is-num">{{ format_number($srv->headshots) }}</td>
                                    <td class="is-num hlx-muted">{{ format_number($srv->hpercent, 1) }}%</td>
                                    <td class="is-num">{{ format_number($srv->hpk, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>

    {{-- ============================================================
         KILLSTATS TAB
         ============================================================ --}}
    <div x-show="tab==='killstats'" x-cloak id="player-panel-killstats" role="tabpanel" aria-labelledby="player-tab-killstats" class="hlx-stack">

        {{-- Skill evolution chart --}}
        @if(!empty($chartData))
            <section class="hlx-card" aria-labelledby="player-skill-evolution">
                <div class="hlx-card__header">
                    <h2 id="player-skill-evolution" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('Skill Evolution (last 30 days)') }}</h2>
                </div>
                <div class="hlx-card__body">
                    <x-charts.skill-chart :canvasId="'skillChart'" :labels="$chartLabels" :data="$chartData" height="200px" />
                </div>
            </section>
        @endif

        @php
            $totalVKills  = max(1, $topVictims->sum('kills'));
            $totalVDeaths = max(1, $topVictims->sum('deaths'));
            $maxVKillPct  = $topVictims->max('kills') ?: 1;
        @endphp

        <div class="hlx-grid hlx-grid--2">
            {{-- Top Victims --}}
            <section class="hlx-card" aria-labelledby="player-victims">
                <div class="hlx-card__header">
                    <h2 id="player-victims" class="hlx-card__title"><x-ui.icon name="target" /> {{ __('Top Victims') }}</h2>
                </div>
                @if($topVictims->isEmpty())
                    <div class="hlx-empty">{{ __('No data') }}</div>
                @else
                    <div class="hlx-table-wrap">
                        <table class="hlx-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th><th scope="col">{{ __('Victim') }}</th>
                                    <th scope="col" class="is-num">{{ __('Kills') }}</th><th scope="col" class="is-num">%</th><th scope="col" style="width:12%;">{{ __('Ratio') }}</th>
                                    <th scope="col" class="is-num">{{ __('Deaths') }}</th><th scope="col" class="is-num">{{ __('K:D') }}</th>
                                    <th scope="col" class="is-num">{{ __('Headshots') }}</th><th scope="col" class="is-num">{{ __('HS:K') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topVictims as $i => $v)
                                    @php $vKpct = format_number($v->kills / $totalVKills * 100, 1); @endphp
                                    <tr>
                                        <td class="hlx-muted">{{ $i + 1 }}</td>
                                        <td>
                                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                                <x-ui.flag :code="$v->flag ?? ''" />
                                                <a href="{{ route('players.show', $v->playerId) }}" class="hlx-link">{{ $v->lastName }}</a>
                                            </span>
                                        </td>
                                        <td class="is-num">{{ format_number($v->kills) }}</td>
                                        <td class="is-num hlx-muted">{{ $vKpct }}%</td>
                                        <td><div class="hlx-progress"><div class="hlx-progress__bar" style="width:{{ $maxVKillPct > 0 ? min(100, round($v->kills / $maxVKillPct * 100)) : 0 }}%;"></div></div></td>
                                        <td class="is-num">{{ format_number($v->deaths) }}</td>
                                        <td class="is-num">{{ format_number($v->kpd, 2) }}</td>
                                        <td class="is-num">{{ format_number($v->headshots) }}</td>
                                        <td class="is-num">{{ $v->kills > 0 ? format_number($v->headshots / $v->kills, 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- Top Killers --}}
            <section class="hlx-card" aria-labelledby="player-killers">
                <div class="hlx-card__header">
                    <h2 id="player-killers" class="hlx-card__title"><x-ui.icon name="skull" /> {{ __('Top Killers') }}</h2>
                </div>
                @if($topKillers->isEmpty())
                    <div class="hlx-empty">{{ __('No data') }}</div>
                @else
                    @php $maxKKillPct = $topKillers->max('kills') ?: 1; $totalKKills = max(1, $topKillers->sum('kills')); @endphp
                    <div class="hlx-table-wrap">
                        <table class="hlx-table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th><th scope="col">{{ __('Killer') }}</th>
                                    <th scope="col" class="is-num">{{ __('Kills') }}</th><th scope="col" class="is-num">%</th><th scope="col" style="width:12%;">{{ __('Ratio') }}</th>
                                    <th scope="col" class="is-num">{{ __('Deaths') }}</th><th scope="col" class="is-num">{{ __('K:D') }}</th>
                                    <th scope="col" class="is-num">{{ __('Headshots') }}</th><th scope="col" class="is-num">{{ __('HS:K') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topKillers as $i => $k)
                                    @php $kKpct = format_number($k->kills / $totalKKills * 100, 1); @endphp
                                    <tr>
                                        <td class="hlx-muted">{{ $i + 1 }}</td>
                                        <td>
                                            <span class="hlx-row" style="flex-wrap:nowrap;">
                                                <x-ui.flag :code="$k->flag ?? ''" />
                                                <a href="{{ route('players.show', $k->playerId) }}" class="hlx-link">{{ $k->lastName }}</a>
                                            </span>
                                        </td>
                                        <td class="is-num">{{ format_number($k->kills) }}</td>
                                        <td class="is-num hlx-muted">{{ $kKpct }}%</td>
                                        <td><div class="hlx-progress"><div class="hlx-progress__bar" style="background:var(--status-error); width:{{ $maxKKillPct > 0 ? min(100, round($k->kills / $maxKKillPct * 100)) : 0 }}%;"></div></div></td>
                                        <td class="is-num">{{ format_number($k->deaths) }}</td>
                                        <td class="is-num">{{ format_number($k->kpd, 2) }}</td>
                                        <td class="is-num">{{ format_number($k->headshots) }}</td>
                                        <td class="is-num">{{ $k->kills > 0 ? format_number($k->headshots / $k->kills, 2) : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>{{-- end Killstats tab --}}

</div>{{-- end x-data tabs --}}

</x-layouts.app>
