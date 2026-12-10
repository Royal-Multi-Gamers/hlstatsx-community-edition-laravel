<x-layouts.app :title="__('Delete my account')" :breadcrumb="[__('Account') => route('account.index')]">
    <div style="background:var(--bg-surface-alt); border:1px solid var(--status-offline); border-radius:var(--border-radius-md); padding:18px; max-width:680px; margin:0 auto;">
        <h2 style="margin:0 0 10px; color:var(--status-offline); font-size:18px;">{{ __('Delete my account') }}</h2>
        <p class="hlx-muted" style="margin:0 0 14px; font-size:13px;">
            {{ __('The account :name (Steam ID :steam) and all its statistics on every server will be deleted. This cannot be undone.', ['name' => $user->name, 'steam' => $user->steam_id]) }}
        </p>
        <form method="POST" action="{{ $action }}">
            @csrf
            <button type="submit" class="hlx-btn-gold">{{ __('Delete permanently') }}</button>
        </form>
    </div>
</x-layouts.app>
