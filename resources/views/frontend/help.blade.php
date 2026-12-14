<x-layouts.app
    :title="__('Help') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), __('Help') => null]">

<div class="hlx-page-head">
    <div>
        <h1 class="hlx-page-title">{{ __('Help') }}</h1>
        <p class="hlx-page-subtitle">{{ __('About HLStatsX') }}</p>
    </div>
</div>

<div class="hlx-stack" style="line-height:1.7;">

    <section class="hlx-card" aria-labelledby="help-about">
        <div class="hlx-card__header">
            <h2 id="help-about" class="hlx-card__title"><x-ui.icon name="help" /> {{ __('About HLStatsX') }}</h2>
        </div>
        <div class="hlx-card__body">
            <p>{{ __('HLStatsX is a real-time stats tracking system for Half-Life and Source engine games. All statistics are generated in real time from game server logs.') }}</p>
        </div>
    </section>

    <section class="hlx-card" aria-labelledby="help-nav">
        <div class="hlx-card__header">
            <h2 id="help-nav" class="hlx-card__title"><x-ui.icon name="menu" /> {{ __('Navigation') }}</h2>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Section') }}</th>
                    <th scope="col">{{ __('Description') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    ['home',      route('home'),           __('Home'),      __('Overview and general statistics')],
                    ['users',     route('players.index'),  __('Players'),   __('Ranked player list with kills, deaths, skill rating')],
                    ['shield',    route('clans.index'),    __('Clans'),     __('Clan rankings and member stats')],
                    ['map',       route('maps.index'),     __('Maps'),      __('Map popularity and kill statistics')],
                    ['crosshair', route('weapons.index'),  __('Weapons'),   __('Weapon usage and efficiency')],
                    ['trophy',    route('awards.index'),   __('Awards'),    __('Daily/global awards, ranks and ribbons')],
                    ['server',    route('servers.index'),  __('Servers'),   __('Active server status and info')],
                    ['globe',     route('countries.index'), __('Countries'), __('Player statistics grouped by country')],
                    ['chat',      route('chat.index'),     __('Chat'),      __('In-game chat log')],
                    ['ban',       route('bans.index'),     __('Bans'),      __('Player ban list')],
                ] as [$icon, $url, $label, $desc])
                    <tr>
                        <td data-primary><a href="{{ $url }}" class="hlx-link hlx-row" style="flex-wrap:nowrap;"><x-ui.icon :name="$icon" /> {{ $label }}</a></td>
                        <td data-label="{{ __('Description') }}" class="is-wrap">{{ $desc }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="hlx-card" aria-labelledby="help-skill">
        <div class="hlx-card__header">
            <h2 id="help-skill" class="hlx-card__title"><x-ui.icon name="chart" /> {{ __('Skill Rating') }}</h2>
        </div>
        <div class="hlx-card__body">
            <p>{{ __('The skill rating is a dynamic score that increases when you get kills and decreases when you die. Kills against stronger opponents give more points; kills against weaker opponents give fewer points.') }}</p>
        </div>
    </section>

    <section class="hlx-card" aria-labelledby="help-account">
        <div class="hlx-card__header">
            <h2 id="help-account" class="hlx-card__title"><x-ui.icon name="user" /> {{ __('Player Account') }}</h2>
        </div>
        <div class="hlx-card__body hlx-stack" style="--card-gap:10px;">
            <p>{{ __('An account lets you edit your public profile and manage your data. It is linked to your Steam account: no password to create.') }}</p>

            <div>
                <h3 style="margin:0 0 6px; color:var(--text-heading); font-size:var(--font-size-base);">{{ __('Create your account') }}</h3>
                <ol style="margin:0 0 0 20px; list-style:decimal;">
                    <li>{!! __('Click :link and sign in on the Steam website.', ['link' => '<a href="' . e(route('steam.login')) . '" class="hlx-link">' . e(__('Steam Login')) . '</a>']) !!}</li>
                    <li>{{ __('On your first sign-in, enter an e-mail address in My Account.') }}</li>
                    <li>{{ __('Click the confirmation link you receive by e-mail. Your account is then unlocked.') }}</li>
                </ol>
                <p class="hlx-muted" style="font-size:var(--font-size-sm); margin-top:6px;">{{ __('Your statistics are found automatically from your Steam ID, on every server. If no profile appears, play at least once on one of our servers.') }}</p>
            </div>

            <div>
                <h3 style="margin:0 0 6px; color:var(--text-heading); font-size:var(--font-size-base);">{{ __('Delete your account and data') }}</h3>
                <ol style="margin:0 0 0 20px; list-style:decimal;">
                    <li>{!! __('Go to :link (signed in, with a confirmed e-mail).', ['link' => '<a href="' . e(route('account.index')) . '" class="hlx-link">' . e(__('My Account')) . '</a>']) !!}</li>
                    <li>{{ __('In "Delete my account", click "Send the confirmation e-mail".') }}</li>
                    <li>{{ __('Open the link received by e-mail (valid for 60 minutes) and confirm with "Delete permanently".') }}</li>
                </ol>
                <div class="hlx-alert hlx-alert--warning" style="margin-top:8px; font-size:var(--font-size-sm);">{{ __('This deletes your account and all your statistics on every server: profile, kills, chat, names, history and awards. It cannot be undone. Bans are kept. If you play again on our servers, a new statistics profile will be created.') }}</div>
            </div>
        </div>
    </section>

    <section class="hlx-card" aria-labelledby="help-commands">
        <div class="hlx-card__header">
            <h2 id="help-commands" class="hlx-card__title"><x-ui.icon name="chat" /> {{ __('In-game Commands') }}</h2>
        </div>
        <div class="hlx-card__body" style="padding-bottom:0;">
            <p>{{ __('You can type the following commands in the game chat (prefix with ! or say):') }}</p>
        </div>
        <table class="hlx-table hlx-table--stack">
            <thead>
                <tr>
                    <th scope="col">{{ __('Command') }}</th>
                    <th scope="col">{{ __('Description') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach([
                    '!statsme' => __('Show your own stats in chat'),
                    '!stats'   => __('Show top 5 players'),
                    '!rank'    => __('Show your current rank'),
                    '!session' => __('Show your current session stats'),
                    '!top10'   => __('Show top 10 players'),
                ] as $cmd => $desc)
                    <tr>
                        <td data-primary><code class="hlx-mono">{{ $cmd }}</code></td>
                        <td data-label="{{ __('Description') }}" class="is-wrap">{{ $desc }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

</div>

</x-layouts.app>
