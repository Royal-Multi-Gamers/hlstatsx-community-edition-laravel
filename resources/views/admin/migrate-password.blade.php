<x-layouts.admin-auth :title="__('Set a new password')">
    <p class="hlx-muted" style="margin:0;">
        {!! __('Hello :name, your account still uses the old sign-in system. Set a new password to continue.', ['name' => '<strong>' . e($username) . '</strong>']) !!}
    </p>

    <form method="POST" action="{{ route('admin.migrate-password.submit') }}" class="hlx-stack hlx-auth__form">
        @csrf
        <div>
            <label for="password" class="hlx-label">{{ __('New password') }}</label>
            <input id="password" type="password" name="password" class="hlx-input hlx-auth__wide"
                   autocomplete="new-password" minlength="8" required autofocus aria-describedby="password-hint">
            <p id="password-hint" class="hlx-auth__hint">{{ __('At least 8 characters.') }}</p>
        </div>
        <div>
            <label for="password_confirmation" class="hlx-label">{{ __('Confirm password') }}</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="hlx-input hlx-auth__wide"
                   autocomplete="new-password" required>
        </div>
        <button type="submit" class="hlx-btn hlx-btn--primary hlx-auth__wide">{{ __('Save and open the admin panel') }}</button>
    </form>
</x-layouts.admin-auth>
