<x-layouts.admin title="Servers">
    <x-slot:actions><a href="{{ route('admin.servers.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Server') }}</a></x-slot:actions>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr><th>ID</th><th>{{ __('Name') }}</th><th>{{ __('Address') }}</th><th>{{ __('Game') }}</th><th>{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @forelse($servers as $server)
                    <tr>
                        <td class="hlx-muted">{{ $server->serverId }}</td>
                        <td class="hlx-text">{{ $server->name }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono); font-size:var(--font-size-sm);">{{ $server->full_address }}</td>
                        <td class="hlx-text">{{ $server->game }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('admin.servers.edit', $server->serverId) }}" class="hlx-link" style="margin-right:8px;">{{ __('Edit') }}</a>
                            <form action="{{ route('admin.servers.destroy', $server->serverId) }}" method="POST" style="display:inline;"
                                  onsubmit="return confirm('Supprimer le serveur {{ addslashes($server->name) }} ?\n\n⚠ Toutes les données liées (config, événements) seront définitivement supprimées.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No servers configured.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-ui.pagination :paginator="$servers" />
</x-layouts.admin>
