<x-layouts.admin title="Awards">
    <x-slot:actions><a href="{{ route('admin.awards.create', ['game' => $game, 'type' => $type]) }}" class="hlx-btn hlx-btn--primary"><x-ui.icon name="plus" /> {{ __('Add Award') }}</a></x-slot:actions>
    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; flex-wrap:wrap; gap:8px;">
        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <x-admin.game-filter :games="$games" :current="$game" route="admin.awards.index" :extra="['type' => $type]" />
            <nav class="hlx-row" style="gap:4px;" aria-label="{{ __('Type') }}">
                @foreach(['' => __('All'), 'W' => __('Weapon'), '1' => __('Player Action'), '2' => __('Player-Player')] as $val => $label)
                    <a href="{{ route('admin.awards.index', ['game' => $game, 'type' => $val]) }}"
                       @class(['hlx-btn', 'hlx-btn--sm', 'hlx-btn--primary' => $type === $val, 'hlx-btn--secondary' => $type !== $val])
                       @if($type === $val) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </div>
    <div class="hlx-card hlx-table-wrap">
        <table class="hlx-table">
            <thead><tr><th>{{ __('Type') }}</th><th>{{ __('Code') }}</th><th>{{ __('Name') }}</th><th>{{ __('Verb') }}</th><th>{{ __('Actions') }}</th></tr></thead>
            <tbody>
                @forelse($awards as $award)
                    @php $typeLabels = ['W'=>'Weapon','1'=>'Player','2'=>'P-P']; @endphp
                    <tr>
                        <td class="hlx-muted" style="font-size:11px;">{{ __($typeLabels[$award->awardType] ?? $award->awardType) }}</td>
                        <td class="hlx-muted" style="font-family:var(--font-family-mono);">{{ $award->code }}</td>
                        <td class="hlx-text">{{ $award->name }}</td>
                        <td class="hlx-muted">{{ $award->verb ?: '—' }}</td>
                        <td style="display:flex; gap:8px;">
                            <a href="{{ route('admin.awards.edit', $award->awardId) }}" class="hlx-link">{{ __('Edit') }}</a>
                            <form method="POST" action="{{ route('admin.awards.destroy', $award->awardId) }}" onsubmit="return confirm('Delete award?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="hlx-link-btn is-danger">{{ __('Delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="hlx-muted" style="text-align:center; padding:20px;">{{ __('No awards found.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
