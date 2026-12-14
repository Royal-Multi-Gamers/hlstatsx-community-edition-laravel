<x-layouts.admin title="Players">

    <form method="GET" style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
        <input type="text" name="search" value="{{ $search }}"
               style="background-color:var(--bg-surface); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:5px 10px; font-size:var(--font-size-sm); width:220px;"
               placeholder="{{ __('Search by name...') }}">
        <input type="text" name="game" value="{{ $game }}"
               style="background-color:var(--bg-surface); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:5px 10px; font-size:var(--font-size-sm); width:100px;"
               placeholder="{{ __('Game code') }}">
        <button type="submit" class="hlx-btn hlx-btn--secondary">{{ __('Search') }}</button>
    </form>

    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>{{ __('Player') }}</th>
                    <th>{{ __('Game') }}</th>
                    <th>{{ __('Skill') }}</th>
                    <th>{{ __('Kills') }}</th>
                    <th>{{ __('Hidden') }}</th>
                    <th>{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($players as $player)
                    <tr>
                        <td class="hlx-muted">{{ $player->playerId }}</td>
                        <td>
                            <x-ui.flag :code="$player->country ?? ''" />
                            {{ $player->lastName }}
                        </td>
                        <td class="hlx-text">{{ $player->game }}</td>
                        <td class="hlx-text">{{ format_number($player->skill) }}</td>
                        <td class="hlx-text">{{ format_number($player->kills) }}</td>
                        <td class="hlx-muted">{{ $player->hideranking ? __('Yes') : __('No') }}</td>
                        <td style="white-space:nowrap;">
                            <a href="{{ route('admin.players.edit', $player->playerId) }}" class="hlx-link" style="margin-right:8px;">{{ __('Edit') }}</a>
                            <form action="{{ route('admin.players.reset-skill', $player->playerId) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="hlx-link-btn">{{ __('Reset Skill') }}</button>
                            </form>
                            <form action="{{ route('admin.players.destroy', $player->playerId) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this player?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No players found.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-ui.pagination :paginator="$players" />

</x-layouts.admin>
