@props(['canvasId' => 'skillChart', 'labels' => [], 'data' => [], 'height' => '200px'])
<x-charts.activity-chart :canvasId="$canvasId" :labels="$labels" :data="$data" :label="__('Skill')" :height="$height" />
