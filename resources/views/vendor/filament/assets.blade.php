@if (isset($data))
    <script>
        window.filamentData = @js($data)

        window.mapPicker = function ({ lat, lng }) {
            return {
                map: null,
                marker: null,

                init() {
                    this.waitUntilVisible(() => {
                        this.setupMap(lat, lng);
                    });
                },

                waitUntilVisible(callback) {
                    const check = () => {
                        if (this.$refs.map && this.$refs.map.offsetWidth > 0) {
                            callback();
                        } else {
                            requestAnimationFrame(check);
                        }
                    };
                    check();
                },

                setupMap(lat, lng) {
                    if (this.map) return;

                    this.map = L.map(this.$refs.map).setView([lat, lng], 15);

                    L.tileLayer(
                        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                        {
                            attribution: '&copy; Esri',
                            maxZoom: 19
                        }
                    ).addTo(this.map);

                    this.marker = L.marker([lat, lng], { draggable: true }).addTo(this.map);

                    this.map.on('click', (e) => {
                        this.marker.setLatLng(e.latlng);
                        this.updateState(e.latlng.lat, e.latlng.lng);
                    });

                    this.marker.on('dragend', () => {
                        const pos = this.marker.getLatLng();
                        this.updateState(pos.lat, pos.lng);
                    });

                    this.map.invalidateSize();
                },

                updateState(lat, lng) {
                    this.$wire.set('data.new_latitude', lat);
                    this.$wire.set('data.new_longitude', lng);
                }
            };
        };
    </script>
@endif

@foreach ($assets as $asset)
    @if (! $asset->isLoadedOnRequest())
        {{ $asset->getHtml() }}
    @endif
@endforeach

<style>
    :root {
        @foreach ($cssVariables ?? [] as $cssVariableName => $cssVariableValue) --{{ $cssVariableName }}:{{ $cssVariableValue }}; @endforeach
    }

    @foreach ($customColors ?? [] as $customColorName => $customColorShades) .fi-color-{{ $customColorName }} { @foreach ($customColorShades as $customColorShade) --color-{{ $customColorShade }}:var(--{{ $customColorName }}-{{ $customColorShade }}); @endforeach } @endforeach
</style>
