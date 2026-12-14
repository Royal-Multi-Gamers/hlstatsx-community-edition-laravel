<x-layouts.admin title="Voice Servers">
    <x-slot:actions><a href="{{ route('admin.voicecomm.create') }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Voice Server') }}</a></x-slot:actions>


    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr>
                    <th style="width:40px;">ID</th>
                    <th style="width:80px;">{{ __('Type') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Address / Guild ID') }}</th>
                    <th style="width:70px;">{{ __('UDP Port') }}</th>
                    <th style="width:80px;">{{ __('Query Port') }}</th>
                    <th>{{ __('Notes') }}</th>
                    <th style="width:100px;">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($servers as $server)
                    @php
                        $typeLabel = match((int)$server->serverType) {
                            0 => 'TeamSpeak',
                            1 => 'Steam Group',
                            2 => 'Discord',
                            default => 'Unknown',
                        };
                        $typeColor = match((int)$server->serverType) {
                            2 => '#5865F2',
                            1 => '#1b2838',
                            default => '#4a9eff',
                        };
                        $typeBg = match((int)$server->serverType) {
                            2 => 'rgba(88,101,242,.15)',
                            1 => 'rgba(23,26,33,.5)',
                            default => 'rgba(74,158,255,.15)',
                        };
                    @endphp
                    <tr>
                        <td class="hlx-muted">{{ $server->serverId }}</td>
                        <td>
                            <span style="font-size:11px; font-weight:600; color:{{ $typeColor }}; background:{{ $typeBg }}; padding:2px 7px; border-radius:3px;">{{ $typeLabel }}</span>
                        </td>
                        <td class="hlx-text" style="font-weight:600;">{{ $server->name }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono); font-size:var(--font-size-sm);">{{ $server->addr }}</td>
                        <td class="hlx-muted" style="text-align:center;">
                            @if((int)$server->serverType === 0){{ $server->UDPPort }}@else -@endif
                        </td>
                        <td class="hlx-muted" style="text-align:center;">
                            @if((int)$server->serverType === 0){{ $server->queryPort }}@else -@endif
                        </td>
                        <td class="hlx-muted" style="font-size:11px;">{{ $server->descr }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('admin.voicecomm.edit', $server->serverId) }}" class="hlx-link" style="margin-right:8px;">{{ __('Edit') }}</a>
                            <form action="{{ route('admin.voicecomm.destroy', $server->serverId) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete {{ addslashes($server->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No voice servers configured.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-ui.pagination :paginator="$servers" />
</x-layouts.admin>
