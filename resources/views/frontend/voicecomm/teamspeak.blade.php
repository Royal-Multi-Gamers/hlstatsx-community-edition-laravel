<x-layouts.app
    :title="'TeamSpeak 3 — ' . $server->name . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Voice Servers' => route('voicecomm.index'), $server->name => null]"
    activeTab="voicecomm">

    <div class="hlx-page-head">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">TeamSpeak 3 — {{ $server->name }}</h1>
        </div>
        <div class="hlx-row">
            @if(!$error && $data)
                <a href="ts3server://{{ $server->addr }}?port={{ $server->UDPPort }}" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>
                    <x-ui.icon name="external" /> {{ __('Connect') }}
                </a>
            @endif
            <a href="{{ route('voicecomm.index') }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Back to Voice Servers') }}</a>
        </div>
    </div>

    @if($error)
        <div class="hlx-alert hlx-alert--warning" role="status">{{ $error }}</div>
    @elseif(!$data)
        <div class="hlx-card hlx-empty">{{ __('No data available.') }}</div>
    @else
        @php
            $info             = $data['info'];
            $channels         = $data['channels'];
            $clientsByChannel = $data['clientsByChannel'];
            $allClients       = $data['clients'];
            $totalSlots       = (int)($info['virtualserver_maxclients'] ?? 0);
            $usedSlots        = (int)($info['virtualserver_clientsonline'] ?? count($allClients));

            // Client state -> [icon, label]; first matching state wins (same order as before).
            $tsClientState = function (array $c): array {
                if (($c['client_away'] ?? 0) == 1)            return ['clock', __('Away')];
                if (($c['client_flag_talking'] ?? 0) == 1)    return ['signal', __('Talking')];
                if (($c['client_output_hardware'] ?? 1) == 0) return ['close', __('Speakers muted')];
                if (($c['client_output_muted'] ?? 0) == 1)    return ['close', __('Speakers muted')];
                if (($c['client_input_hardware'] ?? 1) == 0)  return ['close', __('Microphone muted')];
                if (($c['client_input_muted'] ?? 0) == 1)     return ['close', __('Microphone muted')];
                return ['user', __('Online')];
            };
        @endphp

        {{-- Server summary --}}
        <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('Server') }}" style="margin-bottom:var(--card-gap);">
            <div class="hlx-stat">
                <span class="hlx-stat__icon"><x-ui.icon name="users" /></span>
                <div>
                    <div class="hlx-stat__value">{{ $usedSlots }} / {{ $totalSlots }}</div>
                    <div class="hlx-stat__label">{{ __('Slots used') }}</div>
                </div>
            </div>
            <div class="hlx-stat">
                <span class="hlx-stat__icon"><x-ui.icon name="server" /></span>
                <div>
                    <div class="hlx-stat__value" style="font-size:var(--font-size-lg);">{{ $info['virtualserver_platform'] ?? '-' }}</div>
                    <div class="hlx-stat__label">{{ __('Platform') }}</div>
                </div>
            </div>
            <div class="hlx-stat">
                <span class="hlx-stat__icon"><x-ui.icon name="settings" /></span>
                <div>
                    <div class="hlx-stat__value hlx-truncate" style="font-size:var(--font-size-lg);">{{ $info['virtualserver_version'] ?? '-' }}</div>
                    <div class="hlx-stat__label">{{ __('Version') }}</div>
                </div>
            </div>
        </section>

        <section class="hlx-card" aria-labelledby="ts-channels">
            <div class="hlx-card__header">
                <h2 id="ts-channels" class="hlx-card__title"><x-ui.icon name="signal" /> {{ __('Voice Channels') }}</h2>
            </div>
            <ul class="hlx-list">
                @forelse($channels as $channel)
                    @php
                        $cid      = (int)($channel['cid'] ?? 0);
                        $name     = $channel['channel_name'] ?? 'Channel';
                        $members  = $clientsByChannel[$cid] ?? [];
                        $maxSlots = (int)($channel['channel_maxclients'] ?? -1);
                        $full     = $maxSlots > 0 && count($members) >= $maxSlots;
                    @endphp
                    <li class="hlx-list__item">
                        <div class="hlx-list__main">
                            <div class="hlx-list__title hlx-row" style="font-weight:var(--font-weight-bold); color:{{ $full ? 'var(--status-error)' : 'var(--accent-primary)' }};">
                                {{ $name }}
                                @if($maxSlots > 0)
                                    <span @class(['hlx-badge', 'hlx-badge--error' => $full])>{{ count($members) }}/{{ $maxSlots }}</span>
                                @endif
                            </div>
                            @if($members)
                                <div class="hlx-row" style="margin-top:4px;">
                                    @foreach($members as $client)
                                        @php [$stateIcon, $stateLabel] = $tsClientState($client); @endphp
                                        <span class="hlx-badge" data-tooltip="{{ $stateLabel }}">
                                            <x-ui.icon :name="$stateIcon" /><span class="hlx-sr-only">{{ $stateLabel }}</span>
                                            {{ $client['client_nickname'] ?? __('Unknown') }}
                                            @if(!empty($client['client_country']))
                                                <x-ui.flag :code="strtolower($client['client_country'])" />
                                            @endif
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="hlx-empty">{{ __('No channels available.') }}</li>
                @endforelse
            </ul>
        </section>
    @endif

</x-layouts.app>
