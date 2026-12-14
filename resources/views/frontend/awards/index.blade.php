<x-layouts.app
    :title="__('Awards') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Awards' => null]"
    :gameNav="$game"
    activeTab="awards">

@php
    $tileClass = 'hlx-tile';
    $tileStyle = 'display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 10px; text-align:center; height:100%;';
    $tileGrid  = 'grid-template-columns:repeat(auto-fill, minmax(150px, 1fr)); --card-gap:12px;';
@endphp

<div x-data="{ tab: @js($tab) }">

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Awards') }}</h1>
        </div>
    </div>

    {{-- Tab bar --}}
    <div class="hlx-tabs" role="tablist" aria-label="{{ __('Awards') }}" style="margin-bottom:var(--card-gap);">
        @foreach(['daily' => __('Daily Awards'), 'global' => __('Global Awards'), 'ranks' => __('Ranks'), 'ribbons' => __('Ribbons')] as $key => $label)
            <button type="button" class="hlx-tab" role="tab" id="awards-tab-{{ $key }}" aria-controls="awards-panel-{{ $key }}"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}"
                    :aria-selected="(tab === @js($key)).toString()"
                    x-on:click="tab = @js($key)">{{ $label }}</button>
        @endforeach
    </div>

    {{-- ======================== DAILY AWARDS ======================== --}}
    <section id="awards-panel-daily" role="tabpanel" aria-labelledby="awards-tab-daily" x-show="tab === 'daily'" @if($tab !== 'daily') x-cloak @endif>
        @if($dailyAwards->isEmpty())
            <div class="hlx-card hlx-empty">{{ __('No daily awards configured.') }}</div>
        @else
            <p class="hlx-muted" style="margin-bottom:10px; font-size:var(--font-size-sm);"><x-ui.icon name="clock" /> {{ __('Daily Awards') }} — {{ now()->locale(app()->getLocale())->translatedFormat('l d F') }}</p>
            <div class="hlx-grid" style="{{ $tileGrid }}">
                @foreach($dailyAwards as $award)
                    @php
                        $rg       = $realgame ?: ($realgames[$award->game] ?? $award->game);
                        $img      = asset('hlstatsimg/games/' . $rg . '/dawards/' . rawurlencode(strtolower($award->awardType . '_' . $award->code) . '.png'));
                        $fallback = asset('hlstatsimg/games/' . $rg . '/dawards/w_standard.png');
                        $hasWin   = $award->d_winner_id > 0 && $award->dailyWinner;
                        $url      = route('awards.detail', [$award->awardId, 'game' => $game]);
                    @endphp
                    <article class="{{ $tileClass }}" style="{{ $tileStyle }}">
                        <a href="{{ $url }}" class="hlx-link" style="font-weight:var(--font-weight-bold); color:{{ $hasWin ? 'var(--accent-secondary)' : 'var(--text-heading)' }};">{{ $award->name }}</a>
                        <a href="{{ $url }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ $img }}" alt="" width="72" height="72" loading="lazy" style="object-fit:contain;" onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
                        </a>
                        @if($hasWin)
                            <div style="font-size:var(--font-size-sm);"><x-ui.player-link :player="$award->dailyWinner" /></div>
                        @else
                            <div class="hlx-muted" style="font-size:var(--font-size-sm); font-style:italic;">{{ __('No Award Winner') }}</div>
                        @endif
                        <span class="hlx-badge">{{ $award->d_winner_count ?? 0 }} {{ $award->verb }}</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ======================== GLOBAL AWARDS ======================== --}}
    <section id="awards-panel-global" role="tabpanel" aria-labelledby="awards-tab-global" x-show="tab === 'global'" @if($tab !== 'global') x-cloak @endif>
        @if($globalAwards->isEmpty())
            <div class="hlx-card hlx-empty">{{ __('No global awards configured.') }}</div>
        @else
            <div class="hlx-grid" style="{{ $tileGrid }}">
                @foreach($globalAwards as $award)
                    @php
                        $rg       = $realgame ?: ($realgames[$award->game] ?? $award->game);
                        $img      = asset('hlstatsimg/games/' . $rg . '/gawards/' . rawurlencode(strtolower($award->awardType . '_' . $award->code) . '.png'));
                        $fallback = asset('hlstatsimg/games/' . $rg . '/dawards/w_standard.png');
                        $hasWin   = ($award->g_winner_id ?? 0) > 0 && $award->globalWinner;
                        $url      = route('awards.detail', [$award->awardId, 'game' => $game]);
                    @endphp
                    <article class="{{ $tileClass }}" style="{{ $tileStyle }}">
                        <a href="{{ $url }}" class="hlx-link" style="font-weight:var(--font-weight-bold); color:{{ $hasWin ? 'var(--accent-secondary)' : 'var(--text-heading)' }};">{{ $award->name }}</a>
                        <a href="{{ $url }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ $img }}" alt="" width="72" height="72" loading="lazy" style="object-fit:contain;" onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
                        </a>
                        @if($hasWin)
                            <div style="font-size:var(--font-size-sm);"><x-ui.player-link :player="$award->globalWinner" /></div>
                        @else
                            <div class="hlx-muted" style="font-size:var(--font-size-sm); font-style:italic;">{{ __('No Award Winner') }}</div>
                        @endif
                        <span class="hlx-badge">{{ $award->g_winner_count ?? 0 }} {{ $award->verb }}</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ======================== RANKS ======================== --}}
    <section id="awards-panel-ranks" role="tabpanel" aria-labelledby="awards-tab-ranks" x-show="tab === 'ranks'" @if($tab !== 'ranks') x-cloak @endif>
        @if($ranks->isEmpty())
            <div class="hlx-card hlx-empty">{{ __('No ranks configured.') }}</div>
        @else
            <div class="hlx-grid" style="{{ $tileGrid }}">
                @foreach($ranks as $rank)
                    @php
                        $count    = $rankCounts[$rank->rankId] ?? 0;
                        $img      = asset('hlstatsimg/ranks/' . $rank->image . '.png');
                        $fallback = asset('hlstatsimg/ranks/default.png');
                    @endphp
                    <a href="{{ route('awards.rank', [$rank->rankId, 'game' => $game]) }}" class="{{ $tileClass }}" style="{{ $tileStyle }} text-decoration:none;">
                        <strong style="color:var(--text-heading);">{{ $rank->rankName }}</strong>
                        <span class="hlx-muted" style="font-size:var(--font-size-xs);">({{ format_number($rank->minKills) }}–{{ format_number($rank->maxKills) }} {{ __('kills') }})</span>
                        <img src="{{ $img }}" alt="" width="56" height="56" loading="lazy" style="object-fit:contain;" onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
                        @if($count > 0)
                            <span class="hlx-badge hlx-badge--accent">{{ __('Achieved by :count players', ['count' => $count]) }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ======================== RIBBONS ======================== --}}
    <section id="awards-panel-ribbons" role="tabpanel" aria-labelledby="awards-tab-ribbons" x-show="tab === 'ribbons'" @if($tab !== 'ribbons') x-cloak @endif>
        @if(empty($ribbons))
            <div class="hlx-card hlx-empty">{{ __('No ribbons configured.') }}</div>
        @else
            @php
                $ribbonGroups = collect($ribbons)->groupBy('awardCount');
                $classNum     = 0;
            @endphp
            <div class="hlx-stack">
                @foreach($ribbonGroups as $awardCount => $group)
                    @php $classNum++ @endphp
                    <section class="hlx-card" aria-labelledby="ribbon-class-{{ $classNum }}">
                        <div class="hlx-card__header">
                            <h2 id="ribbon-class-{{ $classNum }}" class="hlx-card__title"><x-ui.icon name="star" /> {{ __('Ribbon Class') }} #{{ $classNum }}</h2>
                            <span class="hlx-badge">{{ $awardCount }} {{ $awardCount != 1 ? __('awards required') : __('award required') }}</span>
                        </div>
                        <div class="hlx-card__body">
                            <div class="hlx-grid" style="{{ $tileGrid }}">
                                @foreach($group as $ribbon)
                                    @php
                                        $img      = asset('hlstatsimg/games/' . ($realgame ?: ($realgames[$ribbon->game] ?? $ribbon->game)) . '/ribbons/' . $ribbon->image);
                                        $fallback = asset('hlstatsimg/award.png');
                                    @endphp
                                    <a href="{{ route('awards.ribbon', [$ribbon->ribbonId, 'game' => $game]) }}" class="{{ $tileClass }}" style="{{ $tileStyle }} text-decoration:none;">
                                        <strong style="color:var(--text-heading);">{{ $ribbon->ribbonName }}</strong>
                                        <img src="{{ $img }}" alt="" width="64" height="64" loading="lazy" style="object-fit:contain;" onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
                                        @if($ribbon->achievedcount > 0)
                                            <span class="hlx-badge hlx-badge--accent">{{ __('Achieved by :count players', ['count' => $ribbon->achievedcount]) }}</span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </section>

</div>

</x-layouts.app>
