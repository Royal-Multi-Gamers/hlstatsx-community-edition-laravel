<x-layouts.app
    :title="$server->name . ' — Steam Group'"
    :breadcrumb="['HLStatsX' => route('home'), 'Voice Servers' => route('voicecomm.index'), $server->name => null]"
    activeTab="voicecomm">

    <div class="hlx-page-head">
        <div class="hlx-row" style="flex-wrap:nowrap; min-width:0;">
            @if($group && $group['avatar'])
                <img src="{{ $group['avatar'] }}" alt="" class="hlx-avatar hlx-avatar--lg" width="64" height="64" style="border-radius:var(--border-radius-md); object-fit:cover;">
            @endif
            <div style="min-width:0;">
                <h1 class="hlx-page-title">{{ $group['name'] ?? $server->name }}</h1>
                @if($group && $group['headline'])
                    <p class="hlx-page-subtitle">{{ $group['headline'] }}</p>
                @endif
            </div>
        </div>
        <div class="hlx-row">
            @if($group && $group['url'])
                <a href="https://steamcommunity.com/groups/{{ $group['url'] }}" target="_blank" rel="noopener noreferrer" class="hlx-btn hlx-btn--primary hlx-btn--sm" data-no-spa>
                    <x-ui.icon name="external" /> {{ __('View on Steam') }}
                </a>
            @endif
            <a href="{{ route('voicecomm.index') }}" class="hlx-btn hlx-btn--ghost hlx-btn--sm"><x-ui.icon name="back" /> {{ __('Back to Voice Servers') }}</a>
        </div>
    </div>

    <div class="hlx-stack">

        @if($error)
            <div class="hlx-alert hlx-alert--error" role="alert">{{ $error }}</div>
        @endif

        @if($group)
            {{-- Stats --}}
            <section class="hlx-grid hlx-grid--stats" aria-label="{{ __('Members') }}">
                @foreach([
                    ['icon' => 'users',   'label' => __('Members'), 'value' => $group['memberCount'],   'color' => 'var(--text-heading)'],
                    ['icon' => 'signal',  'label' => __('Online'),  'value' => $group['membersOnline'], 'color' => 'var(--status-success)'],
                    ['icon' => 'gamepad', 'label' => __('In-Game'), 'value' => $group['membersInGame'], 'color' => 'var(--accent-primary)'],
                    ['icon' => 'chat',    'label' => __('In Chat'), 'value' => $group['membersInChat'], 'color' => 'var(--status-warning)'],
                ] as $stat)
                    <div class="hlx-stat">
                        <span class="hlx-stat__icon" style="color:{{ $stat['color'] }};"><x-ui.icon :name="$stat['icon']" /></span>
                        <div>
                            <div class="hlx-stat__value">{{ format_number($stat['value']) }}</div>
                            <div class="hlx-stat__label">{{ $stat['label'] }}</div>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- Summary --}}
            @if($group['summary'])
                <section class="hlx-card" aria-labelledby="steam-about">
                    <div class="hlx-card__header">
                        <h2 id="steam-about" class="hlx-card__title"><x-ui.icon name="help" /> {{ __('About') }}</h2>
                    </div>
                    <div class="hlx-card__body" style="line-height:1.6; font-size:var(--font-size-sm);">
                        {!! nl2br(e($group['summary'])) !!}
                    </div>
                </section>
            @endif
        @elseif(!$error)
            <div class="hlx-card hlx-empty"><span class="hlx-spinner" aria-hidden="true"></span> {{ __('Loading group data…') }}</div>
        @endif

        {{-- Notes --}}
        @if($server->descr)
            <p class="hlx-muted" style="font-size:var(--font-size-sm);"><strong>{{ __('Notes') }}:</strong> {{ $server->descr }}</p>
        @endif
    </div>

</x-layouts.app>
