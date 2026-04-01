<div id="map" style="height: 500px; width: 100%; border-radius: 12px; z-index: -1000;"></div>

<link
    rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
/>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const lat = {{ $latitude ?? 31.3547 }};
    const lng = {{ $longitude ?? 34.3088 }};

    const map = L.map('map').setView([lat, lng], 15);

    L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: '&copy; Esri & contributors'
        }
    ).addTo(map);

    L.marker([lat, lng]).addTo(map);
});
</script>