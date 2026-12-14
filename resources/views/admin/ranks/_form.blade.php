@php $r = $rank ?? null; @endphp

<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Game') }}</label>
    <select name="game" style="width:100%;">
        @foreach($games as $g)
            <option value="{{ $g->code }}" {{ ($r?->game ?? $selectedGame) === $g->code ? 'selected' : '' }}>{{ $g->name }}</option>
        @endforeach
    </select>
</div>
<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Rank Name') }}</label>
    <input type="text" name="rankName" value="{{ old('rankName', $r?->rankName) }}" required maxlength="50"
           style="width:100%;">
</div>
<div style="margin-bottom:14px;">
    <label class="hlx-label">{{ __('Image filename') }} <span style="font-weight:normal;">{{ __('(e.g. rank1.png)') }}</span></label>
    <input type="text" name="image" value="{{ old('image', $r?->image) }}" required maxlength="30"
           style="width:100%;">
</div>
<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
    <div>
        <label class="hlx-label">{{ __('Min Kills') }}</label>
        <input type="number" name="minKills" value="{{ old('minKills', $r?->minKills ?? 0) }}" required min="0"
               style="width:100%;">
    </div>
    <div>
        <label class="hlx-label">{{ __('Max Kills') }}</label>
        <input type="number" name="maxKills" value="{{ old('maxKills', $r?->maxKills ?? 100) }}" required
               style="width:100%;">
    </div>
</div>
