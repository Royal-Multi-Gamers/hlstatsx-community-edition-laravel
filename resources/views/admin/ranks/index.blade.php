<x-layouts.admin title="Ranks">
    <x-slot:actions><a href="{{ route('admin.ranks.create', ['game' => $game]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Rank') }}</a></x-slot:actions>

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <x-admin.game-filter :games="$games" :current="$game" route="admin.ranks.index" />
    </div>

    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead>
                <tr><th>{{ __('Image') }}</th><th>{{ __('Name') }}</th><th>{{ __('Min Kills') }}</th><th>{{ __('Max Kills') }}</th><th>{{ __('Actions') }}</th></tr>
            </thead>
            <tbody>
                @forelse($ranks as $rank)
                    <tr>
                        <td>
                            <img src="{{ asset('hlstatsimg/ranks/' . $rank->image) }}" alt="{{ $rank->rankName }}"
                                 style="height:24px;" onerror="this.style.display='none'">
                            <span class="hlx-muted" style="font-size:11px;">{{ $rank->image }}</span>
                        </td>
                        <td class="hlx-text">{{ $rank->rankName }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $rank->minKills }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $rank->maxKills }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.ranks.edit', $rank->rankId) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.ranks.destroy', $rank->rankId) }}"
                                  onsubmit="return confirm('Delete rank?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No ranks for this game.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
