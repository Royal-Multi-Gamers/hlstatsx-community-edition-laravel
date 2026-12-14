<x-layouts.admin title="Admin Users">

    <x-slot:actions><a href="{{ route('admin.admin-users.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add User') }}</a></x-slot:actions>

    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr><th>{{ __('Username') }}</th><th>{{ __('Access Level') }}</th><th>{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="hlx-text" style="font-family:var(--font-family-mono);">{{ $user->username }}</td>
                        <td class="hlx-muted">
                            @if($user->acclevel >= 100) <span style="color:var(--accent-primary);">{{ __('Administrator') }}</span>
                            @elseif($user->acclevel >= 80) <span style="color:var(--text-secondary);">{{ __('Restricted') }}</span>
                            @else <span class="hlx-muted">No Access ({{ $user->acclevel }})</span>
                            @endif
                        </td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.admin-users.edit', $user->username) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.admin-users.destroy', $user->username) }}"
                                  onsubmit="return confirm('Delete user {{ $user->username }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No users found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
