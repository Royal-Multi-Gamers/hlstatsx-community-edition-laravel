@php $aw = $award ?? null; @endphp
<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Game') }}</label>
    <select name="game" style="width:100%;">
        @foreach($games as $g)
            <option value="{{ $g->code }}" {{ ($aw?->game ?? $selectedGame) === $g->code ? 'selected' : '' }}>{{ $g->name }}</option>
        @endforeach
    </select>
</div>
<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Type') }}</label>
    <select name="awardType" style="width:100%;">
        <option value="W" {{ old('awardType', $aw?->awardType) === 'W' ? 'selected' : '' }}>{{ __('Weapon') }}</option>
        <option value="1" {{ old('awardType', $aw?->awardType) === '1' ? 'selected' : '' }}>{{ __('Player Action') }}</option>
        <option value="2" {{ old('awardType', $aw?->awardType) === '2' ? 'selected' : '' }}>{{ __('Player-Player Action') }}</option>
    </select>
</div>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
    <div>
        <label class="hlx-label">{{ __('Code') }}</label>
        <input type="text" name="code" value="{{ old('code', $aw?->code) }}" required maxlength="128"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Name') }}</label>
        <input type="text" name="name" value="{{ old('name', $aw?->name) }}" required maxlength="128"
               style="width:100%;">
    </div>
</div>
<div>
    <label class="hlx-label">{{ __('Verb') }} <span style="font-weight:normal;">{{ __('(e.g. "killed the most with")') }}</span></label>
    <input type="text" name="verb" value="{{ old('verb', $aw?->verb) }}" maxlength="128"
           style="width:100%;">
</div>
