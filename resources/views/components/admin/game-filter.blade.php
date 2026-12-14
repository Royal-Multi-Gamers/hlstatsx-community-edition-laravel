@props(['games', 'current', 'route', 'extra' => []])
<form method="GET" action="{{ route($route) }}" class="hlx-row" style="gap:8px;">
    @foreach($extra as $k => $v)
        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
    @endforeach
    <label for="hlx-game-filter" class="hlx-muted" style="font-size:var(--font-size-sm);">{{ __('Game') }}</label>
    <select id="hlx-game-filter" name="game" onchange="this.form.submit()">
        @foreach($games as $g)
            <option value="{{ $g->code }}" @selected($g->code === $current)>{{ $g->name }}</option>
        @endforeach
    </select>
</form>
