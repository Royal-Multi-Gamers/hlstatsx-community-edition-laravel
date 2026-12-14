{{-- Theme-aware line chart (Alpine hlxChart, resources/js/app.js). canvasId kept for backward compatibility. --}}
@props(['canvasId' => 'activityChart', 'labels' => [], 'data' => [], 'label' => 'Activity', 'height' => '180px', 'type' => 'line'])
<div class="hlx-chart" style="height:{{ $height }};"
     x-data="hlxChart(@js(['type' => $type, 'labels' => array_values((array) $labels), 'series' => [['label' => $label, 'data' => array_values((array) $data)]]]))">
    <canvas id="{{ $canvasId }}" x-ref="canvas" role="img" aria-label="{{ $label }}"></canvas>
</div>
