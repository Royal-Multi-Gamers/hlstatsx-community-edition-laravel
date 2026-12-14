{{-- Suggestions panel for the hlxSearch Alpine component (see resources/js/app.js). --}}
<div id="{{ $id }}" class="hlx-search__panel" role="listbox" x-show="open" x-transition.opacity.duration.100ms x-cloak>
    <template x-if="loading && !items.length">
        <div class="hlx-search__status"><span class="hlx-spinner" aria-hidden="true"></span> {{ __('Searching…') }}</div>
    </template>
    <template x-if="error">
        <div class="hlx-search__status" role="alert">{{ __('Search is unavailable right now.') }}</div>
    </template>
    <template x-if="!loading && !error && !items.length">
        <div class="hlx-search__status">{{ __('No results found.') }}</div>
    </template>

    @foreach(['players' => __('Players'), 'clans' => __('Clans'), 'servers' => __('Servers')] as $group => $label)
        <template x-if="results.{{ $group }}.length">
            <div>
                <div class="hlx-dropdown__label">{{ $label }}</div>
                <template x-for="(item, i) in results.{{ $group }}" :key="item.url">
                    <a :href="item.url" class="hlx-dropdown__item" role="option"
                       :class="{ 'is-active': active === index('{{ $group }}', i) }"
                       :aria-selected="(active === index('{{ $group }}', i)).toString()"
                       x-on:click.prevent="go(item.url)">
                        <template x-if="item.flag"><img :src="'/hlstatsimg/flags/' + item.flag.toLowerCase() + '.gif'" alt="" width="18" height="12"></template>
                        <span class="hlx-truncate" x-text="item.name"></span>
                        <span class="hlx-search__meta" x-text="item.meta"></span>
                    </a>
                </template>
            </div>
        </template>
    @endforeach

    <template x-if="q.trim().length >= 2">
        <a :href="'{{ route('search') }}?q=' + encodeURIComponent(q.trim())" class="hlx-dropdown__item" x-on:click.prevent="go($el.href)">
            <x-ui.icon name="search" size="16" /> {{ __('See all results') }}
        </a>
    </template>
</div>
