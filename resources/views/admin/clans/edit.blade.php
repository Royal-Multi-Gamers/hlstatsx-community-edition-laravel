<x-layouts.admin :title="'Edit Clan: ' . $clan->name">
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.clans.update', $clan->clanId) }}" style="max-width:480px;">
        @csrf @method('PUT')
        @foreach(['name' => 'Clan Name', 'tag' => 'Tag', 'homepage' => 'Homepage URL'] as $field => $label)
            <div style="margin-bottom:16px;">
                <label class="hlx-label">{{ __($label) }}</label>
                <input type="text" name="{{ $field }}" value="{{ old($field, $clan->$field) }}"
                       style="width:100%;">
                @error($field) <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        @endforeach
        <div style="display:flex; gap:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.clans.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
