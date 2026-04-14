@once
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endonce

<div
    x-data="mapPicker({ 
        lat: @js($latitude ?? 31.3547),
        lng: @js($longitude ?? 34.3088),
    })"
    x-init="init()"
    wire:ignore
    class="w-full"
>
    <div 
        x-ref="map" 
        style="height: 400px; border-radius: 12px; border: 1px solid #e5e7eb;"
    ></div>
</div>