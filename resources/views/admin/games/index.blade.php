<x-layouts.admin title="Games">
    <x-slot:actions><a href="{{ route('admin.games.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Game') }}</a></x-slot:actions>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr><th>{{ __('Order') }}</th><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Hidden') }}</th><th>{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @forelse($games as $game)
                    <tr>
                        <td class="hlx-muted">{{ (int) ($game->sortorder ?? 0) }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $game->code }}</td>
                        <td class="hlx-text">{{ $game->name }}</td>
                        <td class="hlx-muted">{{ $game->hidden == '1' ? __('Yes') : __('No') }}</td>
                        <td style="display:flex; gap:8px; align-items:center;">
                            <a href="{{ route('admin.games.edit', $game->code) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <a href="{{ route('admin.games.duplicate', $game->code) }}" class="hlx-link" style="color:var(--text-muted);">{{ __('Duplicate') }}</a>
                            <form method="POST" action="{{ route('admin.games.destroy', $game->code) }}"
                                  onsubmit="return confirm('Supprimer le jeu {{ addslashes($game->name) }} ?\n\n⚠ Tous les joueurs, serveurs, armes, rangs, événements et données liées seront définitivement supprimés.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No games found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
