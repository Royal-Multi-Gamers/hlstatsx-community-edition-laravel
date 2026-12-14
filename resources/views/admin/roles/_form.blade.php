@php $r = $role ?? null; @endphp
<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Game') }}</label>
    <select name="game" style="width:100%;">
        @foreach($games as $g)
            <option value="{{ $g->code }}" {{ ($r?->game ?? $selectedGame) === $g->code ? 'selected' : '' }}>{{ $g->name }}</option>
        @endforeach
    </select>
</div>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
    <div>
        <label class="hlx-label">{{ __('Code') }}</label>
        <input type="text" name="code" value="{{ old('code', $r?->code) }}" required maxlength="64"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Name') }}</label>
        <input type="text" name="name" value="{{ old('name', $r?->name) }}" required maxlength="64"
               style="width:100%;">
    </div>
</div>
<div>
    <label style="display:flex; align-items:center; gap:8px; cursor:pointer; color:var(--text-secondary); font-size:var(--font-size-sm);">
        <input type="checkbox" name="hidden" value="1" {{ old('hidden', $r?->hidden) == '1' ? 'checked' : '' }}>
        {{ __('Hidden from public') }}
    </label>
</div>
