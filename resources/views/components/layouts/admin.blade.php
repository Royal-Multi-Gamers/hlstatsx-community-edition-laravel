@props(['title' => null, 'actions' => null])
@php
    $resolvedTitle = $title ?? 'Admin';
    if (is_string($resolvedTitle)) {
        if (preg_match('/^(.*?)(:|—)\s*(.+)$/u', $resolvedTitle, $matches)) {
            $resolvedTitle = trim(__($matches[1])) . ' ' . $matches[2] . ' ' . $matches[3];
        } else {
            $resolvedTitle = __($resolvedTitle);
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $resolvedTitle }} — {{ config('services.hlstats.site_name', 'HLStatsX: CE') }}</title>


    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style id="hlx-theme-vars">
      :root {
        {!! app(\App\Services\ThemeService::class)->getCssVariables(app(\App\Services\ThemeService::class)->getActive()) !!}
      }
    </style>
</head>
<body>
{{-- Header --}}
<x-layout.header :adminMode="true" />

@php
    $isSuper = (bool) auth('admin')->user()?->isSuperAdmin();
    // [label, route name, visible]; the group opens when one of its routes is active.
    $navGroups = [
        __('Dashboard') => [
            [__('Overview'), 'admin.dashboard', true],
        ],
        __('Content') => [
            [__('Players'), 'admin.players', true],
            [__('Clans'), 'admin.clans', true],
            [__('Servers'), 'admin.servers', true],
            [__('Games'), 'admin.games', true],
            [__('Weapons'), 'admin.weapons', true],
            [__('Bans'), 'admin.bans', true],
            [__('Voice Servers'), 'admin.voicecomm', true],
        ],
        __('Game Data') => [
            [__('Ranks'), 'admin.ranks', true],
            [__('Teams'), 'admin.teams', true],
            [__('Roles'), 'admin.roles', true],
            [__('Actions'), 'admin.actions', true],
            [__('Awards'), 'admin.awards', true],
            [__('Ribbons'), 'admin.ribbons', true],
        ],
        __('Configuration') => [
            [__('Options'), 'admin.options', $isSuper],
            [__('Admin Users'), 'admin.admin-users', $isSuper],
            [__('Pages'), 'admin.pages', $isSuper],
            [__('Clan Tags'), 'admin.clan-tags', true],
            [__('Host Groups'), 'admin.host-groups', true],
            [__('Server Config'), 'admin.server-config', true],
        ],
        __('System') => [
            [__('Themes'), 'admin.themes', $isSuper],
            [__('Tools'), 'admin.tools', $isSuper],
            [__('Update'), 'admin.update', $isSuper],
        ],
    ];
    $routeOf  = fn ($name) => $name === 'admin.dashboard' ? route($name) : route($name . '.index');
    $isActive = fn ($name) => request()->routeIs($name === 'admin.dashboard' ? $name : $name . '.*');
@endphp

<div x-data="{ sidebarOpen: false }" class="hlx-admin" x-on:keydown.escape.window="sidebarOpen = false">

    <div class="hlx-admin__scrim" x-show="sidebarOpen" x-on:click="sidebarOpen = false" x-transition.opacity x-cloak></div>

    <nav id="hlx-admin-nav" class="admin-sidebar" :class="{ open: sidebarOpen }" aria-label="{{ __('Administration') }}">
        <div class="admin-sidebar__groups">
            @foreach($navGroups as $group => $items)
                @php $items = array_filter($items, fn ($i) => $i[2]); @endphp
                @continue(empty($items))
                @php $groupActive = collect($items)->contains(fn ($i) => $isActive($i[1])); @endphp
                <div x-data="{ open: @js($groupActive || $loop->first) }" class="admin-sidebar__group">
                    <button type="button" class="sidebar-group-btn" x-on:click="open = !open" :aria-expanded="open.toString()">
                        <span>{{ $group }}</span>
                        <svg :class="{ 'collapsed': !open }" class="sidebar-chevron" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 3.5L5 6.5L8 3.5"/></svg>
                    </button>
                    <div x-show="open" @if(!($groupActive || $loop->first)) x-cloak @endif>
                        @foreach($items as [$label, $name])
                            <a href="{{ $routeOf($name) }}" @class(['active' => $isActive($name)]) @if($isActive($name)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-sidebar__footer">
            @if(empty(auth('admin')->user()?->steam_id))
                <a href="{{ route('steam.login', ['admin' => 1]) }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="login" /> {{ __('Link my Steam account') }}</a>
            @endif
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="logout" /> {{ __('Logout') }}</button>
            </form>
        </div>
    </nav>

    <main class="admin-content">
        <button type="button" class="hlx-admin-toggle" x-on:click="sidebarOpen = true" aria-controls="hlx-admin-nav" :aria-expanded="sidebarOpen.toString()">
            <x-ui.icon name="menu" /> {{ __('Menu') }}
        </button>

        <header class="admin-page-head">
            <h1 class="hlx-page-title">{{ $resolvedTitle }}</h1>
            @if($actions)<div class="hlx-row" style="gap:8px;">{{ $actions }}</div>@endif
        </header>

        @if(session('success'))
            <div class="hlx-alert hlx-alert--success admin-flash" role="status">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="hlx-alert hlx-alert--error admin-flash" role="alert">{{ session('error') }}</div>
        @endif

        {{ $slot }}
    </main>

</div>

<x-layout.footer />
</body>
</html>
