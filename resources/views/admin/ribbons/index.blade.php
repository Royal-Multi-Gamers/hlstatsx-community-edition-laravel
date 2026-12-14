<x-layouts.admin title="Ribbons">
    <x-slot:actions><a href="{{ route('admin.ribbons.create', ['game' => $game]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Ribbon') }}</a></x-slot:actions>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <x-admin.game-filter :games="$games" :current="$game" route="admin.ribbons.index" />
    </div>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Image') }}</th><th>{{ __('Name') }}</th><th>{{ __('Award Code') }}</th><th>{{ __('Count') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($ribbons as $ribbon)
                    <tr>
                        <td>
                            @if($ribbon->image)
                                <img src="/hlstatsimg/ribbons/{{ $ribbon->image }}" alt="{{ $ribbon->ribbonName }}" style="height:20px;" onerror="this.style.display='none'">
                            @else
                                <span class="hlx-muted">—</span>
                            @endif
                        </td>
                        <td class="hlx-text">{{ $ribbon->ribbonName }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $ribbon->awardCode }}</td>
                        <td class="hlx-muted">{{ $ribbon->awardCount }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.ribbons.edit', $ribbon->ribbonId) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.ribbons.destroy', $ribbon->ribbonId) }}" onsubmit="return confirm('Delete ribbon?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No ribbons for this game.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
