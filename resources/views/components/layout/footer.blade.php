@php
    $footerPages = \App\Models\Page::footerLinks();
@endphp
<footer class="hlx-footer">
    <div class="hlx-footer__inner">
        <div>
            <strong style="color:var(--accent-secondary);">HLX:CE</strong>
            &mdash;
            {{-- Intentionally not translated: a fixed phrase lets search engines find every instance. --}}
            Powered by <a href="https://github.com/Royal-Multi-Gamers/hlstatsx-community-edition-laravel" target="_blank" rel="noopener">HLStatsX Community Edition Laravel</a>
            &mdash; GPL-2.0
        </div>

        <nav class="hlx-footer__links" aria-label="{{ __('Footer') }}">
            @foreach($footerPages as $footerPage)
                <a href="{{ route('pages.show', $footerPage->slug) }}">{{ $footerPage->renderedTitle() }}</a>
            @endforeach
            <a href="{{ route('help') }}">{{ __('Help') }}</a>
            <a href="{{ route('cookies') }}" data-cookie-reopen>{{ __('Cookie settings') }}</a>
        </nav>
    </div>
</footer>
