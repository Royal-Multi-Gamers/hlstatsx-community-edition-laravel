<x-layouts.app
    :title="__('Voice Servers') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Voice Servers' => null]"
    activeTab="voicecomm">

@php
    $groups = [
        ['id' => 'discord',   'title' => __('Discord Servers'),      'icon' => 'chat',   'servers' => $discordServers, 'route' => 'voicecomm.discord',
         'addrLabel' => null, 'addr' => null],
        ['id' => 'teamspeak', 'title' => __('TeamSpeak 3 Servers'),  'icon' => 'signal', 'servers' => $tsServers,      'route' => 'voicecomm.teamspeak',
         'addrLabel' => __('Address'), 'addr' => fn ($s) => $s->addr . ':' . $s->UDPPort],
        ['id' => 'steam',     'title' => __('Steam Groups'),         'icon' => 'users',  'servers' => $steamServers,   'route' => 'voicecomm.steam',
         'addrLabel' => __('Steam URL'), 'addr' => fn ($s) => 'steamcommunity.com/groups/' . $s->addr],
    ];
@endphp

    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Voice Servers') }}</h1>
        </div>
    </div>

    <div class="hlx-stack">
        @foreach($groups as $group)
            @continue($group['servers']->isEmpty())
            <section class="hlx-card" aria-labelledby="voice-{{ $group['id'] }}">
                <div class="hlx-card__header">
                    <h2 id="voice-{{ $group['id'] }}" class="hlx-card__title"><x-ui.icon :name="$group['icon']" /> {{ $group['title'] }}</h2>
                    <span class="hlx-badge">{{ $group['servers']->count() }}</span>
                </div>
                <table class="hlx-table hlx-table--stack">
                    <thead>
                        <tr>
                            <th scope="col">{{ $group['id'] === 'steam' ? __('Group Name') : __('Server Name') }}</th>
                            @if($group['addr'])<th scope="col">{{ $group['addrLabel'] }}</th>@endif
                            <th scope="col">{{ __('Notes') }}</th>
                            <th scope="col"><span class="hlx-sr-only">{{ __('View') }}</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($group['servers'] as $server)
                            <tr>
                                <td data-primary class="is-wrap">{{ $server->name }}</td>
                                @if($group['addr'])
                                    <td data-label="{{ $group['addrLabel'] }}" class="hlx-mono hlx-muted" style="font-size:var(--font-size-sm);">{{ $group['addr']($server) }}</td>
                                @endif
                                <td data-label="{{ __('Notes') }}" class="hlx-muted is-wrap">{{ $server->descr }}</td>
                                <td class="is-num">
                                    <a href="{{ route($group['route'], $server->serverId) }}" class="hlx-btn hlx-btn--primary hlx-btn--sm">{{ __('View') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        @endforeach

        @if($discordServers->isEmpty() && $tsServers->isEmpty() && $steamServers->isEmpty())
            <div class="hlx-card hlx-empty">{{ __('No voice servers configured.') }}</div>
        @endif
    </div>

</x-layouts.app>
