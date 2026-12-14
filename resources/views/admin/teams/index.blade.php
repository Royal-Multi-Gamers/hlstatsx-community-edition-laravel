<x-layouts.admin title="Teams">
    <x-slot:actions><a href="{{ route('admin.teams.create', ['game' => $game]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Team') }}</a></x-slot:actions>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <x-admin.game-filter :games="$games" :current="$game" route="admin.teams.index" />
    </div>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Colors') }}</th><th>{{ __('Hidden') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($teams as $team)
                    <tr>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $team->code }}</td>
                        <td class="hlx-text">{{ $team->name }}</td>
                        <td>
                            @if($team->playerlist_bgcolor)
                                <span style="display:inline-block; width:14px; height:14px; background:{{ $team->playerlist_bgcolor }}; border:1px solid var(--border); border-radius:2px; vertical-align:middle; margin-right:4px;"></span>
                                <span class="hlx-muted" style="font-size:11px;">{{ $team->playerlist_bgcolor }}</span>
                            @else
                                <span class="hlx-muted">—</span>
                            @endif
                        </td>
                        <td class="hlx-muted">{{ $team->hidden === '1' ? __('Yes') : __('No') }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.teams.edit', $team->teamId) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.teams.destroy', $team->teamId) }}" onsubmit="return confirm('Delete team?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No teams for this game.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
