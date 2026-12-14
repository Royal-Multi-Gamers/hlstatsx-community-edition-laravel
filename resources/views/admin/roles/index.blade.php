<x-layouts.admin title="Roles">
    <x-slot:actions><a href="{{ route('admin.roles.create', ['game' => $game]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Role') }}</a></x-slot:actions>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <x-admin.game-filter :games="$games" :current="$game" route="admin.roles.index" />
    </div>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Hidden') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $role->code }}</td>
                        <td class="hlx-text">{{ $role->name }}</td>
                        <td class="hlx-muted">{{ $role->hidden === '1' ? __('Yes') : __('No') }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.roles.edit', $role->roleId) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.roles.destroy', $role->roleId) }}" onsubmit="return confirm('Delete role?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No roles for this game.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
