<x-layouts.admin-auth :title="__('HLStatsX Admin')">
    <a href="{{ route('steam.login', ['admin' => 1]) }}" class="hlx-btn hlx-btn--primary hlx-auth__wide">
        <x-ui.icon name="login" /> {{ __('Sign in with Steam') }}
    </a>

    <p class="hlx-auth__divider"><span>{{ __('or with a password') }}</span></p>

    <form method="POST" action="{{ route('admin.login.submit') }}" class="hlx-stack hlx-auth__form">
        @csrf
        <div>
            <label for="username" class="hlx-label">{{ __('Username') }}</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" class="hlx-input hlx-auth__wide"
                   autocomplete="username" required autofocus>
        </div>
        <div>
            <label for="password" class="hlx-label">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" class="hlx-input hlx-auth__wide"
                   autocomplete="current-password" required>
        </div>
        <button type="submit" class="hlx-btn hlx-btn--secondary hlx-auth__wide">{{ __('Sign In') }}</button>
    </form>
</x-layouts.admin-auth>
