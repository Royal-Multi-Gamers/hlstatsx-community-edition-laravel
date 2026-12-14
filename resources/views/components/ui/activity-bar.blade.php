@props(['score' => 0, 'max' => 1])

@php
    $ratio = $max > 0 ? ($score / $max) : 0;
    $ratio = min(1, max(0, $ratio));
    $width = round($ratio * 100);

    if ($ratio > 0.66) {
        $colorClass = 'hlx-activity-high';
    } elseif ($ratio > 0.33) {
        $colorClass = 'hlx-activity-mid';
    } else {
        $colorClass = 'hlx-activity-low';
    }
@endphp

<div class="hlx-progress" role="img" aria-label="{{ __('Activity') }} {{ $width }}%">
    @if($width > 0)<div class="hlx-progress__bar {{ $colorClass }}" style="width:{{ $width }}%;"></div>@endif
</div>
