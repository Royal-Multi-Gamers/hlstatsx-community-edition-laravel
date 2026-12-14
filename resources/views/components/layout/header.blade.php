@props(['adminMode' => false])

@php
    use App\Models\Option;
    use Illuminate\Support\Str;

    $theme        = app(\App\Services\ThemeService::class)->getActive();

    $forumUrl     = Option::get('forum_address', '');
    $showCheaters = Option::get('nav_cheaters', '1') === '1';
    $steamUrl     = Option::get('steam_url', '');
    $discordUrl   = Option::get('discord_url', '');
    $showSteam    = Option::get('nav_steam', '1') === '1' && !empty($steamUrl);
    $showDiscord  = Option::get('nav_discord', '1') === '1' && !empty($discordUrl);
    $showLang     = Option::get('nav_lang_switcher', '1') === '1';

    $games       = \App\Models\Game::navList();

    $availableLocales = collect(\Illuminate\Support\Facades\Cache::remember('available_locales', 86400, fn () =>
        collect(glob(lang_path('*.json')))->map(fn ($f) => pathinfo($f, PATHINFO_FILENAME))->sort()->values()->all()
    ));
    $flagMap = [
        'en' => 'gb', 'fr' => 'fr', 'de' => 'de', 'es' => 'es', 'it' => 'it', 'pt' => 'pt', 'nl' => 'nl', 'ru' => 'ru',
        'zh' => 'cn', 'ja' => 'jp', 'ko' => 'kr', 'ar' => 'sa', 'pl' => 'pl', 'cs' => 'cz', 'tr' => 'tr', 'sv' => 'se',
        'da' => 'dk', 'fi' => 'fi', 'no' => 'no', 'hr' => 'hr', 'hu' => 'hu', 'ro' => 'ro', 'bg' => 'bg', 'uk' => 'ua',
        'sk' => 'sk', 'sl' => 'si', 'el' => 'gr', 'lt' => 'lt', 'lv' => 'lv', 'et' => 'ee',
    ];
    $locale = app()->getLocale();

    // Players, clans and chat are per-game pages: reached through the Games menu / game sub-navigation.
    $primary = [
        ['key' => 'home',    'label' => __('Home'),    'icon' => 'home',   'url' => route('home'),    'active' => request()->routeIs('home')],
        ['key' => 'servers', 'label' => __('Servers'), 'icon' => 'server', 'url' => route('servers.index'), 'active' => request()->routeIs('servers.*')],
    ];
    if ($showCheaters) {
        $primary[] = ['key' => 'bans', 'label' => __('Banned Players'), 'icon' => 'ban', 'url' => route('bans.index'), 'active' => request()->routeIs('bans.*')];
    }

    // Secondary entries: optional pages plus any extra links declared by the theme.
    $more = [];
    $more[] = ['label' => __('Search'), 'icon' => 'search', 'url' => route('search')];
    $more[] = ['label' => __('Help'), 'icon' => 'help', 'url' => route('help')];
    if (!empty($forumUrl) && $forumUrl !== '#') {
        $more[] = ['label' => __('Forums'), 'icon' => 'external', 'url' => $forumUrl, 'external' => true];
    }
    foreach ($theme['header']['nav-buttons'] ?? [] as $btn) {
        $url = (string) ($btn['url'] ?? '');
        if (in_array(Str::lower($btn['label'] ?? ''), ['contents', 'search', 'forums', 'help'], true) || $url === '' || $url === '#') {
            continue; // already covered above
        }
        $more[] = ['label' => __($btn['label']), 'icon' => 'external', 'url' => $url, 'external' => Str::startsWith($url, ['http://', 'https://'])];
    }
    if ($showSteam) {
        $more[] = ['label' => 'Steam', 'icon' => 'external', 'url' => $steamUrl, 'external' => true];
    }
    if ($showDiscord) {
        $more[] = ['label' => 'Discord', 'icon' => 'external', 'url' => $discordUrl, 'external' => true];
    }

    $steamUser = auth()->check() && !empty(auth()->user()?->steam_id) ? auth()->user() : null;
    $isAdmin   = auth('admin')->check();
@endphp

<div class="hlx-progress-bar" data-hlx-progress aria-hidden="true"></div>

<header class="hlx-topbar"
        x-data="{ menu: false, drop: null }"
        x-on:keydown.escape.window="menu = false; drop = null"
        x-on:hlx-navigated.window="menu = false; drop = null"
        x-on:hlx-close-menus.window="menu = false; drop = null"
        x-effect="document.documentElement.style.overflow = menu ? 'hidden' : ''">
    <div class="hlx-topbar__inner">
        <a href="{{ route('home') }}" class="hlx-brand" data-hlx-brand aria-label="{{ __('Home') }}">
            <x-layout.brand :theme="$theme" />
        </a>

        {{-- Desktop navigation --}}
        <nav class="hlx-nav" aria-label="{{ __('Primary') }}">
            @foreach($primary as $link)
                <a href="{{ $link['url'] }}" class="hlx-nav__link" data-nav-key="{{ $link['key'] }}" @if($link['active']) aria-current="page" @endif>
                    {{ $link['label'] }}
                </a>
                @if($link['key'] === 'servers' && $games->isNotEmpty())
                    <div class="hlx-dropdown" x-on:click.outside="drop === 'games' && (drop = null)">
                        <button type="button" class="hlx-nav__link" data-nav-key="games"
                                @if(request()->routeIs('game.show')) aria-current="page" @endif
                                x-on:click="drop = drop === 'games' ? null : 'games'"
                                :aria-expanded="(drop === 'games').toString()" aria-haspopup="true">
                            {{ __('Games') }} <x-ui.icon name="chevron" size="14" />
                        </button>
                        <div class="hlx-dropdown__menu" x-show="drop === 'games'" x-transition.opacity.duration.120ms x-cloak>
                            @foreach($games as $g)
                                <a href="{{ route('game.show', $g->code) }}" class="hlx-dropdown__item" x-on:click="drop = null">
                                    <x-ui.game-logo :game="$g->realgame ?? $g->code" :size="18" />
                                    {{ $g->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach

            <div class="hlx-dropdown" x-on:click.outside="drop === 'more' && (drop = null)">
                <button type="button" class="hlx-nav__link" x-on:click="drop = drop === 'more' ? null : 'more'"
                        :aria-expanded="(drop === 'more').toString()" aria-haspopup="true">
                    {{ __('More') }} <x-ui.icon name="chevron" size="14" />
                </button>
                <div class="hlx-dropdown__menu" x-show="drop === 'more'" x-transition.opacity.duration.120ms x-cloak>
                    @foreach($more as $link)
                        <a href="{{ $link['url'] }}" class="hlx-dropdown__item" x-on:click="drop = null"
                           @if($link['external'] ?? false) target="_blank" rel="noopener" @endif>
                            <x-ui.icon :name="$link['icon']" size="16" /> {{ $link['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>

        <div class="hlx-topbar__tools">
            {{-- Global search --}}
            <form class="hlx-search" role="search" action="{{ route('search') }}" method="GET"
                  x-data="hlxSearch(@js(route('api.search')), @js(route('search')))"
                  x-on:submit.prevent="submit()" x-on:click.outside="open = false">
                <label for="hlx-search-desktop" class="hlx-sr-only">{{ __('Search') }}</label>
                <x-ui.icon name="search" class="hlx-search__icon" />
                <input id="hlx-search-desktop" type="search" name="q" class="hlx-search__input" autocomplete="off"
                       placeholder="{{ __('Search players, clans, servers…') }}"
                       x-model="q" x-on:input="input()" x-on:focus="q.trim().length >= 2 && (open = true)"
                       x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
                       x-on:keydown.escape="open = false"
                       role="combobox" aria-autocomplete="list" aria-controls="hlx-search-results-desktop" :aria-expanded="open.toString()">
                @include('components.layout.search-results', ['id' => 'hlx-search-results-desktop'])
            </form>

            {{-- Language --}}
            @if($showLang && $availableLocales->count() > 1)
                <div class="hlx-dropdown hlx-hide-mobile" x-on:click.outside="drop === 'lang' && (drop = null)">
                    <button type="button" class="hlx-icon-btn" x-on:click="drop = drop === 'lang' ? null : 'lang'"
                            :aria-expanded="(drop === 'lang').toString()" aria-haspopup="true" aria-label="{{ __('Language') }}" data-tooltip="{{ __('Language') }}">
                        <img src="/hlstatsimg/flags/{{ $flagMap[$locale] ?? $locale }}.gif" alt="" width="18" height="12" style="object-fit:cover; border-radius:2px;">
                    </button>
                    <div class="hlx-dropdown__menu hlx-dropdown__menu--right" style="min-width:140px;" x-show="drop === 'lang'" x-transition.opacity.duration.120ms x-cloak>
                        @foreach($availableLocales as $loc)
                            <form method="POST" action="{{ route('language.switch', $loc) }}">
                                @csrf
                                <button type="submit" @class(['hlx-dropdown__item', 'is-current' => $locale === $loc]) @if($locale === $loc) aria-current="true" @endif>
                                    <img src="/hlstatsimg/flags/{{ $flagMap[$loc] ?? $loc }}.gif" alt="" width="18" height="12" style="object-fit:cover; border-radius:2px;">
                                    {{ strtoupper($loc) }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Account --}}
            @if($steamUser || $isAdmin)
                <div class="hlx-dropdown hlx-hide-mobile" x-on:click.outside="drop === 'account' && (drop = null)">
                    <button type="button" class="hlx-icon-btn" x-on:click="drop = drop === 'account' ? null : 'account'"
                            :aria-expanded="(drop === 'account').toString()" aria-haspopup="true" aria-label="{{ __('My Account') }}" data-tooltip="{{ __('My Account') }}">
                        <x-ui.icon name="user" />
                    </button>
                    <div class="hlx-dropdown__menu hlx-dropdown__menu--right" x-show="drop === 'account'" x-transition.opacity.duration.120ms x-cloak>
                        @if($steamUser)
                            <div class="hlx-dropdown__label">{{ $steamUser->name }}</div>
                            <a href="{{ route('account.index') }}" class="hlx-dropdown__item"><x-ui.icon name="user" size="16" /> {{ __('My Account') }}</a>
                            @if($steamUser->player_id)
                                <a href="{{ route('players.show', $steamUser->player_id) }}" class="hlx-dropdown__item"><x-ui.icon name="chart" size="16" /> {{ __('My statistics') }}</a>
                            @endif
                        @endif
                        @if($isAdmin)
                            <a href="{{ route('admin.dashboard') }}" class="hlx-dropdown__item"><x-ui.icon name="settings" size="16" /> {{ __('Admin') }}</a>
                        @endif
                        @if($steamUser)
                            <div class="hlx-dropdown__sep"></div>
                            <form method="POST" action="{{ route('account.logout') }}">
                                @csrf
                                <button type="submit" class="hlx-dropdown__item"><x-ui.icon name="logout" size="16" /> {{ __('Logout') }}</button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <a href="{{ route('steam.login') }}" class="hlx-btn hlx-btn--primary hlx-btn--sm hlx-hide-mobile">
                    <x-ui.icon name="login" size="16" /> {{ __('Steam Login') }}
                </a>
            @endif

            <button type="button" class="hlx-icon-btn hlx-burger" x-on:click="menu = !menu"
                    :aria-expanded="menu.toString()" aria-controls="hlx-drawer" aria-label="{{ __('Menu') }}">
                <x-ui.icon name="menu" x-show="!menu" />
                <x-ui.icon name="close" x-show="menu" x-cloak />
            </button>
        </div>
    </div>

    {{-- Mobile / tablet drawer --}}
    <div id="hlx-drawer" class="hlx-drawer" x-show="menu" x-transition.opacity.duration.150ms x-cloak>
        <div class="hlx-drawer__section">
            <form class="hlx-search" role="search" action="{{ route('search') }}" method="GET"
                  x-data="hlxSearch(@js(route('api.search')), @js(route('search')))" x-on:submit.prevent="submit()">
                <label for="hlx-search-mobile" class="hlx-sr-only">{{ __('Search') }}</label>
                <x-ui.icon name="search" class="hlx-search__icon" />
                <input id="hlx-search-mobile" type="search" name="q" class="hlx-search__input" autocomplete="off"
                       placeholder="{{ __('Search players, clans, servers…') }}"
                       x-model="q" x-on:input="input()" x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
                       role="combobox" aria-autocomplete="list" aria-controls="hlx-search-results-mobile" :aria-expanded="open.toString()">
                @include('components.layout.search-results', ['id' => 'hlx-search-results-mobile'])
            </form>
        </div>

        <nav class="hlx-drawer__section" aria-label="{{ __('Primary') }}">
            @foreach($primary as $link)
                <a href="{{ $link['url'] }}" class="hlx-nav__link" @if($link['active']) aria-current="page" @endif>
                    <x-ui.icon :name="$link['icon']" size="18" /> {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        @if($games->isNotEmpty())
            <div class="hlx-drawer__section">
                <div class="hlx-dropdown__label">{{ __('Games') }}</div>
                @foreach($games as $g)
                    <a href="{{ route('game.show', $g->code) }}" class="hlx-nav__link">
                        <x-ui.game-logo :game="$g->realgame ?? $g->code" :size="18" /> {{ $g->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="hlx-drawer__section">
            @foreach($more as $link)
                <a href="{{ $link['url'] }}" class="hlx-nav__link" @if($link['external'] ?? false) target="_blank" rel="noopener" @endif>
                    <x-ui.icon :name="$link['icon']" size="18" /> {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="hlx-drawer__section">
            @if($steamUser)
                <a href="{{ route('account.index') }}" class="hlx-nav__link"><x-ui.icon name="user" size="18" /> {{ __('My Account') }}</a>
            @else
                <a href="{{ route('steam.login') }}" class="hlx-nav__link"><x-ui.icon name="login" size="18" /> {{ __('Steam Login') }}</a>
            @endif
            @if($isAdmin)
                <a href="{{ route('admin.dashboard') }}" class="hlx-nav__link"><x-ui.icon name="settings" size="18" /> {{ __('Admin') }}</a>
            @endif
        </div>

        @if($showLang && $availableLocales->count() > 1)
            <div class="hlx-drawer__section hlx-row">
                @foreach($availableLocales as $loc)
                    <form method="POST" action="{{ route('language.switch', $loc) }}">
                        @csrf
                        <button type="submit" @class(['hlx-btn', 'hlx-btn--sm', 'hlx-btn--primary' => $locale === $loc, 'hlx-btn--secondary' => $locale !== $loc])>
                            <img src="/hlstatsimg/flags/{{ $flagMap[$loc] ?? $loc }}.gif" alt="" width="18" height="12" style="object-fit:cover;">
                            {{ strtoupper($loc) }}
                        </button>
                    </form>
                @endforeach
            </div>
        @endif
    </div>
</header>
