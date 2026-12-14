<x-layouts.admin :title="'Edit Theme: ' . ($theme['meta']['name'] ?? $slug)">

    <div style="display:grid; grid-template-columns:1fr 300px; gap:24px; align-items:start;">

        <form method="POST" action="{{ route('admin.themes.update', $slug) }}" id="themeForm">
            @csrf @method('PUT')

            <div style="margin-bottom:16px;">
                <label class="hlx-label">{{ __('Theme Name') }}</label>
                <input type="text" name="meta[name]" value="{{ old('meta.name', $theme['meta']['name'] ?? '') }}"
                       style="width:100%;">
            </div>

            <div style="margin-bottom:16px;">
                <label class="hlx-label">{{ __('Description') }}</label>
                <input type="text" name="meta[description]" value="{{ old('meta.description', $theme['meta']['description'] ?? '') }}"
                       style="width:100%;">
            </div>

            <div class="hlx-card hlx-table-wrap" style="margin-bottom:16px;">
                <div style="padding:8px 12px; background-color:var(--bg-surface-alt); border-bottom:1px solid var(--border); font-size:var(--font-size-sm); font-weight:600; color:var(--text-heading);">{{ __('Colors') }}</div>
                <div style="padding:12px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                    @foreach($theme['colors'] ?? [] as $key => $value)
                        <div>
                            <label class="hlx-muted" style="display:block; margin-bottom:3px; font-size:11px; text-transform:capitalize;">{{ str_replace('-', ' ', $key) }}</label>
                            <div style="display:flex; gap:6px; align-items:center;">
                                @if(preg_match('/^#[0-9a-f]{6}$/i', (string) $value))
                                    <input type="color" value="{{ $value }}" oninput="document.getElementById('color_{{ $key }}').value = this.value"
                                           aria-label="{{ $key }}" style="width:32px; height:26px; border:none; padding:0; cursor:pointer; background:none;">
                                @endif
                                <input type="text" name="colors[{{ $key }}]" id="color_{{ $key }}" value="{{ old('colors.' . $key, $value) }}"
                                       style="flex:1; background-color:var(--bg-body); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:4px 8px; font-size:11px; font-family:var(--font-family-mono);">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Schema v2 sections (see docs/THEMES.md); empty sections are skipped --}}
            @foreach(['typography' => __('Typography'), 'layout' => __('Layout'), 'components' => __('Components')] as $section => $sectionLabel)
                @continue(empty($theme[$section]))
                <div class="hlx-card hlx-table-wrap" style="margin-bottom:16px;">
                    <div style="padding:8px 12px; background-color:var(--bg-surface-alt); border-bottom:1px solid var(--border); font-size:var(--font-size-sm); font-weight:600; color:var(--text-heading);">{{ $sectionLabel }}</div>
                    <div style="padding:12px; display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        @foreach($theme[$section] as $key => $value)
                            @continue(!is_scalar($value))
                            <div>
                                <label for="{{ $section }}_{{ $key }}" class="hlx-muted" style="display:block; margin-bottom:3px; font-size:11px;">{{ $key }}</label>
                                <input type="text" name="{{ $section }}[{{ $key }}]" id="{{ $section }}_{{ $key }}" value="{{ old($section . '.' . $key, $value) }}"
                                       style="width:100%; background-color:var(--bg-body); color:var(--text-primary); border:1px solid var(--border); border-radius:var(--border-radius-sm); padding:4px 8px; font-size:11px; font-family:var(--font-family-mono);">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Save Theme') }}</button>
        </form>

        {{-- Live preview panel --}}
        <div style="position:sticky; top:20px;">
            <div style="background-color:var(--bg-surface-alt); border:1px solid var(--border); border-radius:var(--border-radius-md); padding:12px;">
                <div style="font-size:12px; font-weight:600; color:var(--text-heading); margin-bottom:8px;">{{ __('Preview') }}</div>
                <div id="previewBg" style="height:60px; border-radius:var(--border-radius-sm); margin-bottom:8px; background-color:{{ $theme['colors']['bg-body'] ?? '#0d1117' }}; border:1px solid var(--border);"></div>
                <div style="display:flex; gap:4px; margin-bottom:8px;">
                    @foreach(['accent-primary', 'accent-secondary', 'bg-surface', 'bg-surface-alt', 'border'] as $k)
                        <div style="flex:1; height:24px; border-radius:2px; background-color:{{ $theme['colors'][$k] ?? '#333' }};" title="{{ $k }}"></div>
                    @endforeach
                </div>
                <p class="hlx-muted" style="font-size:11px; margin:0;">{{ __('Colors update live as you type hex values.') }}</p>
            </div>
        </div>

    </div>

</x-layouts.admin>
