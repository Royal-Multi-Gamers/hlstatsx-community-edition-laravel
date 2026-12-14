<x-layouts.app
    :title="__('Roles') . ' — ' . config('services.hlstats.site_name')"
    :breadcrumb="['HLStatsX' => route('home'), 'Roles' => null]"
    :gameNav="$game"
    activeTab="roles">

<div class="hlx-page-head">
    <div>
        <h1 class="hlx-page-title">{{ __('Roles') }}</h1>
    </div>
    @if($roles->isNotEmpty())
        <span class="hlx-badge hlx-badge--accent">{{ $roles->count() }}</span>
    @endif
</div>

@if($roles->isEmpty())
    <div class="hlx-card hlx-empty">{{ __('No roles configured for this game.') }}</div>
@else
    <div class="hlx-grid" style="grid-template-columns:repeat(auto-fill, minmax(150px, 1fr)); grid-auto-rows:1fr; --card-gap:12px;">
        @foreach($roles as $role)
            @php
                $rg       = $realgame ?: ($realgames[$role->game] ?? $role->game);
                $img      = asset('hlstatsimg/games/' . $rg . '/roles/' . rawurlencode(strtolower($role->code) . '.png'));
                $fallback = asset('hlstatsimg/games/' . $rg . '/roles/default.png');
            @endphp
            <a href="{{ route('roles.show', [$role->code, 'game' => $game]) }}" class="hlx-tile"
               style="display:flex; flex-direction:column; align-items:center; gap:6px; padding:14px 10px; text-align:center; text-decoration:none;">
                {{-- fixed image slot: role art ranges from 32px icons to tall figures, or is missing --}}
                <span class="hlx-role-tile__img">
                    <img src="{{ $img }}" alt="" width="56" height="56" loading="lazy"
                         onerror="this.onerror=()=>this.remove();this.src='{{ $fallback }}'">
                </span>
                <strong style="color:var(--text-heading);">{{ $role->name }}</strong>
                <span class="hlx-muted hlx-mono" style="font-size:var(--font-size-xs);">{{ $role->code }}</span>
            </a>
        @endforeach
    </div>
@endif

</x-layouts.app>
