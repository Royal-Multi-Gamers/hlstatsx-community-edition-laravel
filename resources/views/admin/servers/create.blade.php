<x-layouts.admin title="Add Server">
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.servers.store') }}" style="max-width:480px;">
        @csrf
        @foreach(['name' => 'Server Name', 'address' => 'IP Address', 'port' => 'Port', 'publicaddress' => 'Public Address (optional)', 'rcon_password' => 'RCON Password (optional)'] as $field => $label)
            <div style="margin-bottom:14px;">
                <label for="{{ $field }}" class="hlx-label">{{ __($label) }}</label>
                <input id="{{ $field }}" type="{{ $field === 'rcon_password' ? 'password' : 'text' }}" name="{{ $field }}"
                       value="{{ $field === 'rcon_password' ? '' : old($field) }}" @if($field === 'rcon_password') autocomplete="new-password" @endif
                       style="width:100%;">
                @error($field) <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Game') }}</label>
            <select name="game" style="width:100%;">
                @foreach($games as $g)
                    <option value="{{ $g->code }}" @selected(old('game') === $g->code)>{{ $g->name }} ({{ $g->code }})</option>
                @endforeach
            </select>
            @error('game') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">
                {{ __('Admin Mod') }} <span style="color:var(--status-offline);">*</span>
            </label>
            <select name="game_mod" required
                    style="width:100%;">
                <option value="" disabled {{ old('game_mod') === null ? 'selected' : '' }}>{{ __('PLEASE SELECT') }}</option>
                @foreach($mods as $mod)
                    <option value="{{ $mod->code }}" @selected(old('game_mod') === $mod->code)>{{ $mod->name }}</option>
                @endforeach
            </select>
            @error('game_mod') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            <div class="hlx-muted" style="font-size:var(--font-size-sm); margin-top:4px;">
                {{ __('La configuration par défaut du jeu et du mod sera automatiquement appliquée.') }}
            </div>
        </div>
        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Create Server') }}</button>
            <a href="{{ route('admin.servers.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
