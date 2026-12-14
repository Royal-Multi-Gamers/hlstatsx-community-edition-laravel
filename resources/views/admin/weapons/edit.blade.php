<x-layouts.admin :title="'Edit Weapon: ' . $weapon->name">
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.weapons.update', $weapon->weaponId) }}" style="max-width:480px;">
        @csrf @method('PUT')
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Weapon Name') }}</label>
            <input type="text" name="name" value="{{ old('name', $weapon->name) }}" required
                   style="width:100%;">
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Modifier') }}</label>
            <input type="number" step="0.01" name="modifier" value="{{ old('modifier', $weapon->modifier) }}"
                   style="width:100%;">
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.weapons.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
