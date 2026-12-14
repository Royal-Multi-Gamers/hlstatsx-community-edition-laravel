<x-layouts.admin :title="'Edit Server: ' . $server->name">
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.servers.update', $server->serverId) }}" style="max-width:480px;">
        @csrf @method('PUT')
        @foreach(['name' => 'Server Name', 'address' => 'IP Address', 'port' => 'Port', 'publicaddress' => 'Public Address'] as $field => $label)
            <div style="margin-bottom:14px;">
                <label for="{{ $field }}" class="hlx-label">{{ __($label) }}</label>
                <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ old($field, $server->$field) }}"
                       style="width:100%;">
                @error($field) <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        @endforeach
        {{-- Never echoed back: blank keeps the stored password --}}
        <div style="margin-bottom:14px;">
            <label for="rcon_password" class="hlx-label">{{ __('RCON Password') }}</label>
            <input id="rcon_password" type="password" name="rcon_password" style="width:100%;" autocomplete="new-password"
                   placeholder="{{ $server->rcon_password !== '' && $server->rcon_password !== null ? '••••••••' : '' }}" aria-describedby="rcon-hint">
            <p id="rcon-hint" class="hlx-auth__hint">{{ $server->rcon_password ? __('Leave blank to keep the current password.') : __('No password set.') }}</p>
            @if($server->rcon_password)
                <label class="hlx-row" style="gap:6px; margin-top:6px; font-size:var(--font-size-sm); color:var(--text-secondary);">
                    <input type="checkbox" name="rcon_clear" value="1"> {{ __('Remove the RCON password') }}
                </label>
            @endif
            @error('rcon_password') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Game') }}</label>
            <select name="game" style="width:100%;">
                @foreach($games as $g)
                    <option value="{{ $g->code }}" @selected(old('game', $server->game) === $g->code)>{{ $g->name }} ({{ $g->code }})</option>
                @endforeach
            </select>
            @error('game') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Admin Mod') }}</label>
            <select name="game_mod"
                    style="width:100%;">
                @foreach($mods as $mod)
                    <option value="{{ $mod->code }}" @selected(old('game_mod', $currentMod) === $mod->code)>{{ $mod->name }}</option>
                @endforeach
            </select>
            @error('game_mod') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.servers.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
