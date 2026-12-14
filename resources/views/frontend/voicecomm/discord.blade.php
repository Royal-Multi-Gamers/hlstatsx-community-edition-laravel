<x-layouts.app
    :title="'Discord — ' . $server->name . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Voice Servers' => route('voicecomm.index'), $server->name => null]"
    activeTab="voicecomm">

    <div class="hlx-page-head">
        <div style="min-width:0;">
            <h1 class="hlx-page-title">Discord — {{ $server->name }}</h1>
        </div>
        <div class="hlx-row">
            @if(!$error && $widget && !empty($widget['instant_invite']))
                <a href="{{ $widget['instant_invite'] }}" target="_blank" rel="noopener noreferrer" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>
                    <x-ui.icon name="external" /> {{ __('Join Server') }}
                </a>
            @endif
            <a href="{{ route('voicecomm.index') }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Back to Voice Servers') }}</a>
        </div>
    </div>

    @if($error)
        <div class="hlx-alert hlx-alert--warning" role="status">{{ $error }}</div>
    @elseif(!$widget)
        <div class="hlx-card hlx-empty">{{ __('No data available.') }}</div>
    @else
        @php
            // Discord presence status -> theme status colour
            $statusColors = [
                'online' => 'var(--status-success)',
                'idle'   => 'var(--status-warning)',
                'dnd'    => 'var(--status-error)',
            ];
            $voiceMembers  = [];
            $onlineMembers = [];
            foreach ($widget['members'] ?? [] as $member) {
                if (isset($member['channel_id'])) {
                    $voiceMembers[$member['channel_id']][] = $member;
                } else {
                    $onlineMembers[] = $member;
                }
            }
        @endphp

        <div class="hlx-grid hlx-grid--2">

            {{-- Voice Channels --}}
            <section class="hlx-card" aria-labelledby="discord-channels">
                <div class="hlx-card__header">
                    <h2 id="discord-channels" class="hlx-card__title"><x-ui.icon name="signal" /> {{ __('Voice Channels') }}</h2>
                </div>
                <ul class="hlx-list">
                    @forelse($widget['channels'] ?? [] as $channel)
                        <li class="hlx-list__item">
                            <div class="hlx-list__main">
                                <div class="hlx-list__title" style="color:var(--accent-primary); font-weight:var(--font-weight-bold);">{{ $channel['name'] }}</div>
                                @if(!empty($voiceMembers[$channel['id']]))
                                    <div class="hlx-row" style="margin-top:4px;">
                                        @foreach($voiceMembers[$channel['id']] as $member)
                                            <span class="hlx-badge">
                                                <span class="hlx-status-dot" style="background:{{ $statusColors[$member['status'] ?? 'online'] ?? $statusColors['online'] }};"></span>
                                                {{ $member['username'] ?? __('Unknown') }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="hlx-empty">{{ __('No voice channels visible.') }}</li>
                    @endforelse
                </ul>
            </section>

            {{-- Online Members --}}
            <section class="hlx-card" aria-labelledby="discord-members">
                <div class="hlx-card__header">
                    <h2 id="discord-members" class="hlx-card__title"><x-ui.icon name="users" /> {{ __('Online Members') }}</h2>
                    <span class="hlx-badge hlx-badge--success">{{ $widget['presence_count'] ?? count($onlineMembers) }}</span>
                </div>
                <ul class="hlx-list">
                    @forelse($onlineMembers as $member)
                        <li class="hlx-list__item">
                            <span class="hlx-status-dot" style="background:{{ $statusColors[$member['status'] ?? 'online'] ?? $statusColors['online'] }};"></span>
                            <div class="hlx-list__main">
                                <div class="hlx-list__title">{{ $member['username'] ?? __('Unknown') }}</div>
                                @if(!empty($member['game']['name']))
                                    <div class="hlx-list__meta">{{ $member['game']['name'] }}</div>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="hlx-empty">{{ __('No members currently online.') }}</li>
                    @endforelse
                </ul>
            </section>
        </div>
    @endif

</x-layouts.app>
