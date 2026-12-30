<x-filament-widgets::widget>
    <x-filament::section>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold">Peta Pemantauan Risiko Kesehatan (Balita, Bumil & Lansia)</h2>
        </div>

        <form wire:submit="updateMapData" class="mb-4">
            {{ $this->form }}
        </form>

        <!-- Map Container using Alpine.js to ensure it loads in Filament's SPA mode -->
        <div 
            wire:ignore
            x-data="{
                map: null,
                markersGroup: null,
                redIcon: null,
                greenIcon: null,
                orangeIcon: null,

                initMap() {
                    if (!document.getElementById('leaflet-css')) {
                        let link = document.createElement('link');
                        link.id = 'leaflet-css';
                        link.rel = 'stylesheet';
                        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                        document.head.appendChild(link);
                    }

                    if (typeof L === 'undefined') {
                        if (!document.getElementById('leaflet-js')) {
                            let script = document.createElement('script');
                            script.id = 'leaflet-js';
                            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                            document.head.appendChild(script);
                        }
                        setTimeout(() => this.initMap(), 100);
                        return;
                    }
                    if (this.map) return;

                    this.map = L.map(this.$refs.mapContainer, {
                        maxBounds: [
                            [-7.9, 109.2], // Southwest (Cilacap border approx)
                            [-7.4, 110.0]  // Northeast (Purworejo/Wonosobo border approx)
                        ],
                        maxBoundsViscosity: 1.0,
                        minZoom: 10
                    }).setView([$wire.mapCenterLat, $wire.mapCenterLng], $wire.mapZoom);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '© OpenStreetMap'
                    }).addTo(this.map);

                    this.markersGroup = L.layerGroup().addTo(this.map);

                    const createIcon = (colorHex) => {
                        return L.divIcon({
                            className: 'custom-div-icon',
                            html: `<div style='background-color: ${colorHex}; width: 24px; height: 24px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 6px rgba(0,0,0,0.4);'></div>`,
                            iconSize: [24, 24],
                            iconAnchor: [12, 12]
                        });
                    };

                    this.redIcon = createIcon('#fca5a5');    // Pastel Red (Bahaya)
                    this.greenIcon = createIcon('#86efac');  // Pastel Green (Aman)
                    this.orangeIcon = createIcon('#fdba74'); // Pastel Orange (Waspada)

                    // Initial render
                    this.updateMarkers($wire.mapData);

                    // Watch for Livewire data changes dynamically
                    $wire.$watch('mapData', (value) => {
                        this.updateMarkers(value);
                    });
                    
                    $wire.$watch('filter_kategori', () => {
                        this.updateMarkers($wire.mapData);
                    });
                },

                updateMarkers(posyandus) {
                    if (!this.map || !this.markersGroup) return;

                    this.markersGroup.clearLayers();

                    posyandus.forEach((p) => {
                        var lat = parseFloat(p.lat);
                        var lng = parseFloat(p.lng);
                        
                        if (!isNaN(lat) && !isNaN(lng)) {
                            let mode = $wire.filter_kategori;
                            let total_bahaya = 0;
                            let total_waspada = 0;
                            
                            let popupHTML = `<div style='font-family: sans-serif; min-width: 150px;'>
                                <strong style='font-size: 14px;'>${p.nama}</strong><br/>
                                <div style='margin-top: 5px; font-size: 13px;'>`;

                            if (mode === 'semua' || mode === 'balita') {
                                total_bahaya += p.balita_bahaya;
                                total_waspada += p.balita_waspada;
                                if (p.balita_bahaya > 0 || p.balita_waspada > 0) {
                                    popupHTML += `<span style='color: #dc2626;'>Balita: ${p.balita_bahaya} Bahaya, ${p.balita_waspada} Waspada</span><br/>`;
                                }
                            }
                            
                            if (mode === 'semua' || mode === 'bumil') {
                                total_bahaya += p.bumil_bahaya;
                                total_waspada += p.bumil_waspada;
                                if (p.bumil_bahaya > 0 || p.bumil_waspada > 0) {
                                    popupHTML += `<span style='color: #ea580c;'>Bumil: ${p.bumil_bahaya} Bahaya, ${p.bumil_waspada} Waspada</span><br/>`;
                                }
                            }

                            if (mode === 'semua' || mode === 'lansia') {
                                total_bahaya += p.lansia_bahaya;
                                total_waspada += p.lansia_waspada;
                                if (p.lansia_bahaya > 0 || p.lansia_waspada > 0) {
                                    popupHTML += `<span style='color: #7c3aed;'>Lansia: ${p.lansia_bahaya} Bahaya, ${p.lansia_waspada} Waspada</span>`;
                                }
                            }

                            if (total_bahaya === 0 && total_waspada === 0) {
                                popupHTML += `<span style='color: #16a34a;'>Semua Pasien Aman</span>`;
                            }
                            
                            popupHTML += `</div></div>`;

                            var icon = this.greenIcon; // Default Aman
                            if (total_bahaya > 0) {
                                icon = this.redIcon;
                            } else if (total_waspada > 0) {
                                icon = this.orangeIcon;
                            }

                            L.marker([lat, lng], {icon: icon}).addTo(this.markersGroup).bindPopup(popupHTML);
                        }
                    });

                    // Set center dan zoom dinamis berdasarkan backend
                    this.map.setView([$wire.mapCenterLat, $wire.mapCenterLng], $wire.mapZoom, {
                        animate: true,
                        duration: 1.5
                    });
                }
            }"
            x-init="initMap()"
        >
            <div x-ref="mapContainer" style="height: 500px; border-radius: 8px; z-index: 1;"></div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
