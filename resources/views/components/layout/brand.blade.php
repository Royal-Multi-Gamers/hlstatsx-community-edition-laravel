@props(['theme' => []])
@php
    $logo = $theme['logo'] ?? [];
    $text = $logo['text'] ?? config('services.hlstats.site_name', 'HLStatsX: CE');
@endphp
@if(!empty($logo['image']))
    <img src="{{ asset($logo['image']) }}" alt="{{ $text }}" class="hlx-brand__logo">
    @if($logo['show-text'] ?? false)
        <span class="hlx-brand__text">{{ $text }}</span>
    @endif
@else
    @if($logo['show-icon'] ?? true)
        <span class="hlx-brand__icon" aria-hidden="true">{{ mb_strtoupper(mb_substr($text, 0, 1)) }}</span>
    @endif
    <span class="hlx-brand__text">{{ $text }}</span>
@endif
