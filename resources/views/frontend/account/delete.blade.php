<x-layouts.app :title="__('Delete my account')" :breadcrumb="[__('Account') => route('account.index')]">
    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('Delete my account') }}</h1>
        </div>
    </div>

    <section class="hlx-card" style="border-color:var(--status-error);" aria-labelledby="delete-confirm">
        <div class="hlx-card__header">
            <h2 id="delete-confirm" class="hlx-card__title" style="color:var(--status-error);"><x-ui.icon name="ban" /> {{ __('Delete permanently') }}</h2>
        </div>
        <div class="hlx-card__body">
            <div class="hlx-alert hlx-alert--error" style="margin-bottom:14px;">
                {{ __('The account :name (Steam ID :steam) and all its statistics on every server will be deleted. This cannot be undone.', ['name' => $user->name, 'steam' => $user->steam_id]) }}
            </div>
            <form method="POST" action="{{ $action }}" class="hlx-row">
                @csrf
                <button type="submit" class="hlx-btn hlx-btn--danger">{{ __('Delete permanently') }}</button>
                <a href="{{ route('account.index') }}" class="hlx-btn hlx-btn--ghost">{{ __('My Account') }}</a>
            </form>
        </div>
    </section>
</x-layouts.app>
