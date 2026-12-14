{{-- Theme-aware Leaflet map (Alpine hlxMap, resources/js/app.js); initialised when scrolled into view. --}}
@props(['containerId' => 'serverMap', 'markers' => [], 'playerMarkers' => [], 'height' => '380px', 'tileUrl' => null, 'centerLat' => null, 'centerLng' => null, 'zoom' => null])
@php
    use App\Http\Controllers\Admin\AdminOptionsController;
    use App\Models\Option;

    $region = Option::get('map_region', 'france');
    $coords = AdminOptionsController::REGION_COORDS[$region] ?? AdminOptionsController::REGION_COORDS['france'];
@endphp
<div id="{{ $containerId }}" role="region" aria-label="{{ __('World Map') }}"
     style="width:100%; height:{{ $height }}; border-radius:var(--border-radius-md);"
     x-data="hlxMap(@js([
        'servers' => array_values($markers),
        'players' => array_values($playerMarkers),
        'tileUrl' => $tileUrl ?? 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        'lat'     => (float) ($centerLat ?? $coords['lat']),
        'lng'     => (float) ($centerLng ?? $coords['lng']),
        'zoom'    => (int) ($zoom ?? $coords['zoom']),
     ]))"></div>
