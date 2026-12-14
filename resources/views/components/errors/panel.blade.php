@props([
    'code'       => '500',
    'title'      => '',
    'message'    => '',
    'showSearch' => false,
])

@php
    $links = [
        ['icon' => 'home',   'label' => __('Home'),    'url' => route('home')],
        ['icon' => 'users',  'label' => __('Players'), 'url' => route('players.index')],
        ['icon' => 'server', 'label' => __('Servers'), 'url' => route('servers.index')],
        ['icon' => 'shield', 'label' => __('Clans'),   'url' => route('clans.index')],
        ['icon' => 'map',    'label' => __('Maps'),    'url' => route('maps.index')],
        ['icon' => 'trophy', 'label' => __('Awards'),  'url' => route('awards.index')],
    ];
    $icon = match ((string) $code) {
        '403'        => 'shield',
        '404', '410' => 'search',
        '419', '429' => 'clock',
        default      => 'help',
    };
@endphp

<section class="hlx-card hlx-reveal" style="max-width:640px; margin:48px auto; text-align:center;">
    <div class="hlx-card__body hlx-stack" style="align-items:center; padding:40px var(--card-padding);">

        <span class="hlx-stat__icon" style="width:56px; height:56px;"><x-ui.icon :name="$icon" size="28" /></span>

        <div class="hlx-num" style="font-size:72px; line-height:1; font-weight:var(--font-weight-bold); color:var(--accent-primary); letter-spacing:-.04em;" aria-hidden="true">
            {{ $code }}
        </div>

        <div>
            <h1 class="hlx-page-title">{{ $title }}</h1>
            <p class="hlx-page-subtitle" style="margin-top:8px; line-height:1.7;">{{ $message }}</p>
        </div>

        @if($showSearch)
            <form action="{{ route('search') }}" method="get" class="hlx-toolbar" role="search" style="width:100%; max-width:420px; justify-content:center;">
                <div class="hlx-toolbar__field hlx-toolbar__field--grow">
                    <label for="error-search" class="hlx-sr-only">{{ __('Search') }}</label>
                    <input id="error-search" type="search" name="q" value="{{ request()->query('q') }}" class="hlx-input"
                           placeholder="{{ __('Search for a player, clan or server…') }}">
                </div>
                <button type="submit" class="hlx-btn hlx-btn--primary"><x-ui.icon name="search" /> {{ __('Search') }}</button>
            </form>
        @endif

        <nav class="hlx-row" style="justify-content:center;" aria-label="{{ __('Navigation') }}">
            @foreach($links as $link)
                <a href="{{ $link['url'] }}" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon :name="$link['icon']" /> {{ $link['label'] }}</a>
            @endforeach
        </nav>

    </div>
</section>
