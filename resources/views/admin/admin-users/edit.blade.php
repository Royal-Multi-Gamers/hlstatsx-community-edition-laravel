<x-layouts.admin :title="'Edit User: ' . $user->username">
    @if($errors->any())
        <div style="background-color:rgba(248,81,73,0.1); border:1px solid var(--status-offline); border-radius:var(--border-radius-sm); padding:8px 12px; margin-bottom:16px; color:var(--status-offline); font-size:var(--font-size-sm);">
            {{ $errors->first() }}
        </div>
    @endif

    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.admin-users.update', $user->username) }}" style="max-width:440px;">
        @csrf @method('PUT')
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('SteamID64') }}</label>
            <input type="text" name="steam_id" value="{{ old('steam_id', $steamId) }}" pattern="7656119[0-9]{10}" placeholder="7656119XXXXXXXXXX"
                   style="width:100%; box-sizing:border-box; background-color:var(--bg-body); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:6px 10px; font-size:var(--font-size-sm); font-family:var(--font-family-mono);">
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('New Password') }} <span style="font-weight:normal;">{{ __('(leave blank to keep current)') }}</span></label>
            <input type="password" name="password" minlength="12"
                   style="width:100%;">
        </div>
        <div style="margin-bottom:20px;">
            <label class="hlx-label">{{ __('Access Level') }}</label>
            <select name="acclevel" style="width:100%;">
                <option value="0"   {{ $user->acclevel == 0   ? 'selected' : '' }}>{{ __('No Access') }}</option>
                <option value="80"  {{ $user->acclevel == 80  ? 'selected' : '' }}>{{ __('Restricted') }}</option>
                <option value="100" {{ $user->acclevel == 100 ? 'selected' : '' }}>{{ __('Administrator') }}</option>
            </select>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.admin-users.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
