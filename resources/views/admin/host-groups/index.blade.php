<x-layouts.admin title="Host Groups">
    <x-slot:actions><a href="{{ route('admin.host-groups.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Host Group') }}</a></x-slot:actions>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Name') }}</th><th>{{ __('Pattern') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($groups as $group)
                    <tr>
                        <td class="hlx-text">{{ $group->name }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $group->pattern }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.host-groups.edit', $group->id) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.host-groups.destroy', $group->id) }}" onsubmit="return confirm('Delete host group?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No host groups defined.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
