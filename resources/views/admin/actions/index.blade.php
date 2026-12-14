<x-layouts.admin title="Actions">
    <x-slot:actions><a href="{{ route('admin.actions.create', ['game' => $game]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Action') }}</a></x-slot:actions>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <x-admin.game-filter :games="$games" :current="$game" route="admin.actions.index" />
    </div>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Description') }}</th><th>{{ __('Player Pts') }}</th><th>{{ __('Team Pts') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($actions as $action)
                    <tr>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $action->code }}</td>
                        <td class="hlx-text">{{ $action->description ?: '—' }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $action->reward_player > 0 ? '+' : '' }}{{ $action->reward_player }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $action->reward_team > 0 ? '+' : '' }}{{ $action->reward_team }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.actions.edit', $action->id) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.actions.destroy', $action->id) }}" onsubmit="return confirm('Delete action?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No actions for this game.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
