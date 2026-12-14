<x-layouts.admin title="Add Voice Server">
    <form class="hlx-card hlx-form-card" method="POST" action="{{ route('admin.voicecomm.store') }}" style="max-width:520px;" x-data="{ type: '{{ old('serverType', '0') }}' }">
        @csrf

        {{-- Type --}}
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Server Type') }}</label>
            <select name="serverType" x-model="type"
                    style="width:100%;">
                <option value="0" @selected(old('serverType', '0') === '0')>{{ __('TeamSpeak 3') }}</option>
                <option value="1" @selected(old('serverType') === '1')>{{ __('Steam Group') }}</option>
                <option value="2" @selected(old('serverType') === '2')>{{ __('Discord') }}</option>
            </select>
            @error('serverType') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        {{-- Name --}}
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Server Name') }}</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   style="width:100%;">
            @error('name') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        {{-- Address / Guild ID --}}
        <div style="margin-bottom:14px;">
            <label class="hlx-label">
                <span x-show="type === '0'">{{ __('Server IP / Hostname') }}</span>
                <span x-show="type === '1'">{{ __('Steam Group URL') }}</span>
                <span x-show="type === '2'">{{ __('Discord Guild ID') }}</span>
            </label>
            <input type="text" name="addr" value="{{ old('addr') }}"
                   :placeholder="type === '2' ? 'e.g. 123456789012345678' : (type === '1' ? 'e.g. RoyalMultiGamers' : 'e.g. ts.example.com or 1.2.3.4')"
                   style="width:100%;">
            <div x-show="type === '2'" style="font-size:11px; color:var(--text-secondary); margin-top:4px;">
                {{ __('Enable the server widget in Discord → Server Settings → Widget, and paste the Server ID here.') }}
            </div>
            <div x-show="type === '1'" style="font-size:11px; color:var(--text-secondary); margin-top:4px;">
                {{ __('Enter the Steam Group custom URL (the part after steamcommunity.com/groups/).') }}
            </div>
            @error('addr') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        {{-- UDP Port + Query Port (TeamSpeak only) --}}
        <div x-show="type === '0'" style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
            <div>
                <label class="hlx-label">{{ __('UDP Port (Voice)') }}</label>
                <input type="number" name="UDPPort" value="{{ old('UDPPort', 9987) }}" min="1" max="65535"
                       style="width:100%;">
                @error('UDPPort') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            </div>
            <div>
                <label class="hlx-label">{{ __('Query Port (ServerQuery TCP)') }}</label>
                <input type="number" name="queryPort" value="{{ old('queryPort', 10011) }}" min="1" max="65535"
                       style="width:100%;">
                @error('queryPort') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- Password (TeamSpeak) / Invite Code (Discord) --}}
        <div x-show="type === '0' || type === '2'" style="margin-bottom:14px;">
            <label class="hlx-label">
                <span x-show="type === '2'">{{ __('Invite Code') }} <span style="color:var(--text-secondary); font-weight:400;">{{ __('(e.g.') }} <code>{{ __('rmg') }}</code> {{ __('— for stats fallback when widget is off)') }}</span></span>
                <span x-show="type !== '2'">{{ __('Server Password (optional)') }}</span>
            </label>
            <input type="text" name="password" value="{{ old('password') }}"
                   :placeholder="type === '2' ? 'e.g. rmg' : ''"
                   style="width:100%;">
            @error('password') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        {{-- Description --}}
        <div style="margin-bottom:14px;">
            <label class="hlx-label">{{ __('Notes / Description (optional)') }}</label>
            <input type="text" name="descr" value="{{ old('descr') }}" maxlength="255"
                   style="width:100%;">
            @error('descr') <div style="color:var(--status-offline); font-size:var(--font-size-sm); margin-top:4px;">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex; gap:8px; margin-top:8px;">
            <button type="submit" class="hlx-btn hlx-btn--primary">{{ __('Create') }}</button>
            <a href="{{ route('admin.voicecomm.index') }}" class="hlx-btn hlx-btn--secondary">{{ __('Cancel') }}</a>
        </div>
    </form>
</x-layouts.admin>
