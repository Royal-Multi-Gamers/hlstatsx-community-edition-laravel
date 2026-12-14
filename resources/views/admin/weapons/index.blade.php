<x-layouts.admin title="Weapons">
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr><th>ID</th><th>{{ __('Name') }}</th><th>{{ __('Code') }}</th><th>{{ __('Game') }}</th><th>{{ __('Kills') }}</th><th>{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @forelse($weapons as $weapon)
                    <tr>
                        <td class="hlx-muted">{{ $weapon->weaponId }}</td>
                        <td class="hlx-text">{{ $weapon->name }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono); font-size:var(--font-size-sm);">{{ $weapon->code }}</td>
                        <td class="hlx-text">{{ $weapon->game }}</td>
                        <td class="hlx-text">{{ format_number($weapon->kills) }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('admin.weapons.edit', $weapon->weaponId) }}" class="hlx-link" style="margin-right:8px;">{{ __('Edit') }}</a>
                            <form action="{{ route('admin.weapons.destroy', $weapon->weaponId) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this weapon?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No weapons found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-ui.pagination :paginator="$weapons" />
</x-layouts.admin>
