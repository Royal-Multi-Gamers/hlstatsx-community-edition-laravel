<x-layouts.app :title="__('My Account')" :breadcrumb="[__('Account') => route('account.index')]">
    <div class="hlx-page-head">
        <div>
            <h1 class="hlx-page-title">{{ __('My Account') }}</h1>
        </div>
        @if($user)
            <form method="POST" action="{{ route('account.logout') }}">
                @csrf
                <button type="submit" class="hlx-btn hlx-btn--secondary hlx-btn--sm"><x-ui.icon name="logout" /> {{ __('Sign out') }}</button>
            </form>
        @endif
    </div>

    <div class="hlx-stack">
        @if(session('success'))
            <div class="hlx-alert hlx-alert--success" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="hlx-alert hlx-alert--error" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if(!$user)
            <section class="hlx-card" aria-labelledby="account-signin">
                <div class="hlx-card__header">
                    <h2 id="account-signin" class="hlx-card__title"><x-ui.icon name="login" /> {{ __('Sign in with Steam') }}</h2>
                </div>
                <div class="hlx-card__body">
                    <p class="hlx-muted" style="margin:0 0 14px;">
                        {{ __('Use your Steam account to access your player space and edit your profile information.') }}
                    </p>
                    <a href="{{ route('steam.login') }}" class="hlx-btn hlx-btn--primary" data-no-spa>{{ __('Continue with Steam') }}</a>
                </div>
            </section>
        @else
            {{-- Account e-mail: required and confirmed before anything else is unlocked --}}
            <section class="hlx-card" aria-labelledby="account-email-title">
                <div class="hlx-card__header">
                    <h2 id="account-email-title" class="hlx-card__title"><x-ui.icon name="user" /> {{ __('Account e-mail') }}</h2>
                </div>
                <div class="hlx-card__body">
                    @if($user->hasVerifiedEmail())
                        <p class="hlx-muted" style="margin:0 0 12px;">
                            {{ __('Confirmed address:') }} <span class="hlx-text">{{ $user->email }}</span>
                        </p>
                    @elseif($user->hasPlaceholderEmail())
                        <div class="hlx-alert hlx-alert--warning" style="margin-bottom:12px;">
                            {{ __('Add an e-mail address to finish setting up your account. You will receive a link to confirm it.') }}
                        </div>
                    @else
                        <div class="hlx-alert hlx-alert--warning" style="margin-bottom:12px;">
                            {{ __('A confirmation link has been sent to :email. Click it to unlock your account.', ['email' => $user->email]) }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('account.email') }}" class="hlx-toolbar">
                        @csrf
                        <div class="hlx-toolbar__field hlx-toolbar__field--grow">
                            <label for="account_email" class="hlx-label">{{ __('E-mail Address:') }}</label>
                            <input id="account_email" name="account_email" type="email" required autocomplete="email" class="hlx-input"
                                   value="{{ old('account_email', $user->hasPlaceholderEmail() ? '' : $user->email) }}">
                        </div>
                        <button type="submit" class="hlx-btn hlx-btn--primary">
                            {{ !$user->hasVerifiedEmail() && !$user->hasPlaceholderEmail() ? __('Resend the link') : __('Save') }}
                        </button>
                    </form>
                </div>
            </section>

            @if($user->hasVerifiedEmail())
                @if(!$player)
                    <section class="hlx-card" aria-labelledby="account-linked">
                        <div class="hlx-card__header">
                            <h2 id="account-linked" class="hlx-card__title"><x-ui.icon name="shield" /> {{ __('Account linked') }}</h2>
                        </div>
                        <div class="hlx-card__body">
                            <p class="hlx-muted" style="margin:0;">
                                {{ __('Your Steam account is connected, but no HLStats profile could be found for it.') }}
                            </p>
                        </div>
                    </section>
                @else
                    <section class="hlx-card" aria-labelledby="account-profile">
                        <div class="hlx-card__header">
                            <h2 id="account-profile" class="hlx-card__title"><x-ui.icon name="user" /> {{ __('Player Profile') }}</h2>
                        </div>
                        <div class="hlx-card__body hlx-stack" style="--card-gap:14px;">
                            <div class="hlx-grid hlx-grid--2" style="--card-gap:10px;">
                                <div>
                                    <div class="hlx-label">{{ __('Steam ID') }}</div>
                                    <div class="hlx-text hlx-mono" style="overflow-wrap:anywhere;">{{ $user->steam_id }}</div>
                                </div>
                                <div>
                                    <div class="hlx-label">{{ __('Player') }}</div>
                                    <div class="hlx-text">{{ $player->lastName }}</div>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('account.update') }}" class="hlx-stack" style="--card-gap:12px;">
                                @csrf

                                <div>
                                    <label for="fullName" class="hlx-label">{{ __('Real Name:') }}</label>
                                    <input id="fullName" name="fullName" type="text" class="hlx-input" style="width:100%;" value="{{ old('fullName', $player->fullName ?? '') }}">
                                </div>

                                <div>
                                    <label for="email" class="hlx-label">{{ __('E-mail Address:') }}</label>
                                    <input id="email" name="email" type="email" class="hlx-input" style="width:100%;" value="{{ old('email', $player->email ?? '') }}">
                                </div>

                                <div>
                                    <label for="homepage" class="hlx-label">{{ __('Home Page:') }}</label>
                                    <input id="homepage" name="homepage" type="url" class="hlx-input" style="width:100%;" value="{{ old('homepage', $player->homepage ?? '') }}">
                                </div>

                                <div class="hlx-row">
                                    <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
                                </div>
                            </form>
                        </div>
                    </section>
                @endif

                <section class="hlx-card" aria-labelledby="account-delete" style="border-color:var(--status-error);">
                    <div class="hlx-card__header">
                        <h2 id="account-delete" class="hlx-card__title" style="color:var(--status-error);"><x-ui.icon name="ban" /> {{ __('Delete my account') }}</h2>
                    </div>
                    <div class="hlx-card__body">
                        <p class="hlx-muted" style="margin:0 0 12px;">
                            {{ __('Deletes your account and all your statistics on every server. You will receive an e-mail to confirm.') }}
                        </p>
                        <form method="POST" action="{{ route('account.delete.request') }}">
                            @csrf
                            <button type="submit" class="hlx-btn hlx-btn--danger">{{ __('Send the confirmation e-mail') }}</button>
                        </form>
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-layouts.app>
