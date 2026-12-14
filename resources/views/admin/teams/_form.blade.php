@php $t = $team ?? null; @endphp

<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Game') }}</label>
    <select name="game" style="width:100%;">
        @foreach($games as $g)
            <option value="{{ $g->code }}" {{ ($t?->game ?? $selectedGame) === $g->code ? 'selected' : '' }}>{{ $g->name }}</option>
        @endforeach
    </select>
</div>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
    <div>
        <label class="hlx-label">{{ __('Code') }}</label>
        <input type="text" name="code" value="{{ old('code', $t?->code) }}" required maxlength="64"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Name') }}</label>
        <input type="text" name="name" value="{{ old('name', $t?->name) }}" required maxlength="64"
               style="width:100%;">
    </div>
</div>
<div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; margin-bottom:14px;">
    <div>
        <label class="hlx-label">{{ __('BG Color') }} <span style="font-weight:normal;">{{ __('(#hex)') }}</span></label>
        <input type="text" name="playerlist_bgcolor" value="{{ old('playerlist_bgcolor', $t?->playerlist_bgcolor) }}" maxlength="7" placeholder="{{ __('#1a2a3a') }}"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Text Color') }} <span style="font-weight:normal;">{{ __('(#hex)') }}</span></label>
        <input type="text" name="playerlist_color" value="{{ old('playerlist_color', $t?->playerlist_color) }}" maxlength="7" placeholder="{{ __('#ffffff') }}"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Sort Index') }}</label>
        <input type="number" name="playerlist_index" value="{{ old('playerlist_index', $t?->playerlist_index ?? 0) }}" required min="0"
               style="width:100%;">
    </div>
</div>
<div>
    <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:var(--text-secondary); font-size:var(--font-size-sm);">
        <input type="checkbox" name="hidden" value="1" {{ old('hidden', $t?->hidden) == '1' ? 'checked' : '' }}>
        {{ __('Hidden from public') }}
    </label>
</div>
