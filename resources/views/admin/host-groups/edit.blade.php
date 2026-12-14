<x-layouts.admin :title="'Edit Host Group: ' . $group->name">
    @if($errors->any())<div style="background-color:rgba(248,81,73,0.1); border:1px solid var(--status-offline); border-radius:var(--border-radius-sm); padding:8px 12px; margin-bottom:16px; color:var(--status-offline); font-size:var(--font-size-sm);">{{ $errors->first() }}</div>@endif
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.host-groups.update', $group->id) }}" style="max-width:440px;">
        @csrf @method('PUT')
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Name') }}</label>
            <input type="text" name="name" value="{{ old('name', $group->name) }}" required maxlength="255"
                   style="width:100%;">
        </div>
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Pattern') }}</label>
            <input type="text" name="pattern" value="{{ old('pattern', $group->pattern) }}" required maxlength="255"
                   style="width:100%;">
        </div>
        <div style="display:flex; gap:8px; margin-top:20px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save') }}</button>
            <a href="{{ route('admin.host-groups.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
