<x-layouts.admin title="Create Admin User">
    @if($errors->any())
        <div style="background-color:rgba(248,81,73,0.1); border:1px solid var(--status-offline); border-radius:var(--border-radius-sm); padding:8px 12px; margin-bottom:16px; color:var(--status-offline); font-size:var(--font-size-sm);">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.admin-users.store') }}" style="max-width:440px;">
        @csrf
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Username') }}</label>
            <input type="text" name="username" value="{{ old('username') }}" required maxlength="16"
                   style="width:100%;">
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('SteamID64') }}</label>
            <input type="text" name="steam_id" value="{{ old('steam_id') }}" pattern="7656119[0-9]{10}" placeholder="7656119XXXXXXXXXX"
                   style="width:100%; box-sizing:border-box; background-color:var(--bg-body); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:6px 10px; font-size:var(--font-size-sm); font-family:var(--font-family-mono);">
            <span style="font-size:11px; color:var(--text-secondary);">{{ __('Lets this admin sign in with Steam. Password becomes optional.') }}</span>
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Password') }}</label>
            <input type="password" name="password" minlength="12"
                   style="width:100%;">
            <span style="font-size:11px; color:var(--text-secondary);">{{ __('12 characters minimum. Stored with bcrypt.') }}</span>
        </div>
        <div style="margin-bottom:20px;">
            <label class="hlx-label">{{ __('Access Level') }}</label>
            <select name="acclevel" style="width:100%;">
                <option value="0">{{ __('No Access') }}</option>
                <option value="80">{{ __('Restricted') }}</option>
                <option value="100" selected>{{ __('Administrator') }}</option>
            </select>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Create') }}</button>
            <a href="{{ route('admin.admin-users.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
