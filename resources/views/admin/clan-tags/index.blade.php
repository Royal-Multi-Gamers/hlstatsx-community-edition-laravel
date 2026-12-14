<x-layouts.admin title="Clan Tags">
    <x-slot:actions><a href="{{ route('admin.clan-tags.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Clan Tag') }}</a></x-slot:actions>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Pattern') }}</th><th>{{ __('Position') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($tags as $tag)
                    <tr>
                        <td class="hlx-text" style="font-family:var(--font-family-mono);">{{ $tag->pattern }}</td>
                        <td class="hlx-muted">{{ $tag->position }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.clan-tags.edit', $tag->id) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.clan-tags.destroy', $tag->id) }}" onsubmit="return confirm('Delete clan tag?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No clan tags defined.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
