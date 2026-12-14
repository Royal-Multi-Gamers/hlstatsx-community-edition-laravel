@props(['crumbs' => []])

@php
    $siteName = (string) \App\Models\Option::get('sitename', config('services.hlstats.site_name', 'HLStatsX'));
@endphp

<nav class="hlx-breadcrumb" aria-label="{{ __('Breadcrumb') }}">
    <ol>
        <li><a href="{{ route('home') }}" class="hlx-link" title="{{ $siteName }}">{{ $siteName }}</a></li>
        @foreach($crumbs as $label => $url)
            {{-- the site root is already the first crumb --}}
            @continue($url === route('home'))
            @php $label = __((string) $label); @endphp
            <li>
                @if($url && !$loop->last)
                    <a href="{{ $url }}" class="hlx-link" title="{{ $label }}">{{ $label }}</a>
                @else
                    <span aria-current="page" title="{{ $label }}">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
