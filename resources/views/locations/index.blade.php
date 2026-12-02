@extends('layouts.app')

@section('title', 'Yerleşke ve Etkinlik Haritası — İstanbul Üniversitesi')
@section('meta_description', 'Geoapify destekli etkileşimli yerleşke ve etkinlik konumu arama haritası.')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<style>
    .map-shell {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 24px;
        align-items: start;
        margin-bottom: 40px;
    }

    @media (max-width: 960px) {
        .map-shell {
            grid-template-columns: 1fr;
        }
    }

    .map-sidebar {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        padding: 26px;
        box-shadow: var(--shadow-card);
    }

    .map-canvas-card {
        background: var(--surface-card);
        border: 1px solid var(--border-cream);
        border-radius: var(--radius-hero);
        overflow: hidden;
        box-shadow: var(--shadow-card);
    }

    #geoapifyMap {
        width: 100%;
        height: 540px;
        z-index: 1;
    }

    .preset-btn {
        display: block;
        width: 100%;
        text-align: left;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid var(--border-cream);
        background: var(--surface-card-subtle);
        color: var(--iu-navy);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .preset-btn:hover {
        border-color: var(--iu-crimson);
        color: var(--iu-crimson);
        background: var(--canvas-tint);
    }

    .result-box {
        margin-top: 18px;
        padding: 16px;
        border-radius: 12px;
        background: var(--canvas-tint);
        border: 1px solid var(--border-cream);
        font-size: 13px;
        line-height: 1.6;
    }

    .coord-chip {
        display: inline-block;
        font-family: var(--font-mono);
        font-size: 11.5px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #FFFFFF;
        border: 1px solid var(--border-cream);
        color: var(--iu-navy);
        margin-top: 6px;
    }
</style>
@endpush

@section('content')
<div class="container">
    <div style="margin-bottom: 24px; display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div>
            <span class="badge-pill badge-crimson" style="margin-bottom: 8px;">Geoapify Konum & Harita Servisi</span>
            <h1 style="font-family: var(--font-serif); font-size: 32px; color: var(--iu-navy); margin: 0;">
                Yerleşke ve Etkinlik Haritası
            </h1>
            <p style="font-size: 14.5px; color: var(--ink-secondary); margin-top: 6px;">
                Adres veya yerleşke adı arayarak canlı koordinatları (Forward Geocoding) ve etkileşimli harita konumunu görüntüleyin.
            </p>
        </div>

        <div style="display: flex; align-items: center; gap: 8px;">
            <label for="mapStyleSelect" style="font-size: 12.5px; font-weight: 700; color: var(--ink-secondary);">Harita Stili:</label>
            <select id="mapStyleSelect" class="form-select" style="width: auto; padding: 7px 14px; font-size: 13px;">
                <option value="osm-bright" selected>OSM Bright (Varsayılan)</option>
                <option value="osm-carto">OSM Carto</option>
                <option value="positron">Positron (Minimal)</option>
                <option value="dark-matter">Dark Matter (Koyu)</option>
            </select>
        </div>
    </div>

    <div class="map-shell">
        <!-- Left Search & Results Sidebar -->
        <aside class="map-sidebar">
            <form id="geocodeForm">
                <div class="form-group">
                    <label class="form-label" for="addressInput">Adres veya Etkinlik Mekanı</label>
                    <input
                        type="text"
                        id="addressInput"
                        class="form-control"
                        placeholder="Örn: Beyazıt Meydanı, Fatih, İstanbul"
                        value="Beyazıt Meydanı, Fatih, İstanbul"
                        required
                    >
                </div>
                <button type="submit" id="searchBtn" class="btn btn-primary" style="width: 100%; justify-content: center;">
                    <span>Konumu Haritada Bul</span>
                </button>
            </form>

            <!-- Quick Campus Presets -->
            <div style="margin-top: 22px; padding-top: 18px; border-top: 1px solid var(--border-cream);">
                <div style="font-size: 11.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.6px; color: var(--ink-secondary); margin-bottom: 10px;">
                    Hızlı Yerleşke Konumları
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    <button type="button" class="preset-btn" data-query="İstanbul Üniversitesi Beyazıt Yerleşkesi, Fatih, İstanbul">Beyazıt Merkez Yerleşkesi</button>
                    <button type="button" class="preset-btn" data-query="İstanbul Tıp Fakültesi, Çapa, Fatih, İstanbul">Çapa — İstanbul Tıp Fakültesi</button>
                    <button type="button" class="preset-btn" data-query="İstanbul Üniversitesi Laleli, Fatih, İstanbul">Laleli — Fen & Edebiyat</button>
                    <button type="button" class="preset-btn" data-query="Taksim Meydanı, Beyoğlu, İstanbul">Taksim Meydanı (Örnek Etkinlik)</button>
                </div>
            </div>

            <!-- Live Geocoding Result Inspector -->
            <div id="geocodeResultBox" class="result-box">
                <div style="font-weight: 700; color: var(--iu-navy); margin-bottom: 4px;" id="resTitle">Beyazıt Meydanı</div>
                <div style="color: var(--ink-charcoal);" id="resFormatted">Konum bilgisi yükleniyor...</div>
                <div id="resMeta" style="margin-top: 8px;"></div>
            </div>
        </aside>

        <!-- Right Interactive Map Canvas -->
        <div class="map-canvas-card">
            <div id="geoapifyMap"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    (function () {
        const defaultLat = 41.0102262;
        const defaultLon = 28.9642308;

        const map = L.map('geoapifyMap').setView([defaultLat, defaultLon], 15);
        let tileLayer = null;

        function setMapStyle(style) {
            if (tileLayer) {
                map.removeLayer(tileLayer);
            }
            tileLayer = L.tileLayer('/api/maps/tile/' + encodeURIComponent(style) + '/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: 'Powered by Geoapify | &copy; OpenStreetMap contributors'
            }).addTo(map);
        }

        setMapStyle('osm-bright');

        const marker = L.marker([defaultLat, defaultLon]).addTo(map);

        const addressInput = document.getElementById('addressInput');
        const searchBtn = document.getElementById('searchBtn');
        const resTitle = document.getElementById('resTitle');
        const resFormatted = document.getElementById('resFormatted');
        const resMeta = document.getElementById('resMeta');

        async function searchLocation(query) {
            if (!query || !query.trim()) return;

            searchBtn.disabled = true;
            searchBtn.textContent = 'Aranıyor...';

            try {
                const resp = await fetch('/api/locations/geocode?text=' + encodeURIComponent(query.trim()) + '&lang=tr', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await resp.json();

                if (!resp.ok || !data.available || data.lat === null || data.lon === null) {
                    resTitle.textContent = 'Sonuç Bulunamadı';
                    resFormatted.textContent = data.error_message || 'Bu adres için koordinat bulunamadı.';
                    resMeta.innerHTML = '';
                    return;
                }

                map.flyTo([data.lat, data.lon], 16, { duration: 0.8 });
                marker.setLatLng([data.lat, data.lon]);
                marker.bindPopup(
                    '<strong>' + (data.name || data.city || query) + '</strong><br>' +
                    (data.formatted || '')
                ).openPopup();

                resTitle.textContent = data.name || data.city || query;
                resFormatted.textContent = data.formatted || 'Adres çözümlendi.';
                resMeta.innerHTML =
                    '<span class="coord-chip">Lat: ' + Number(data.lat).toFixed(6) + '</span> ' +
                    '<span class="coord-chip">Lon: ' + Number(data.lon).toFixed(6) + '</span>' +
                    (data.confidence !== null ? ' <span class="coord-chip">Güven: ' + Math.round(data.confidence * 100) + '%</span>' : '');
            } catch (err) {
                resTitle.textContent = 'Bağlantı Hatası';
                resFormatted.textContent = 'Konum servisine şu anda ulaşılamıyor.';
                resMeta.innerHTML = '';
            } finally {
                searchBtn.disabled = false;
                searchBtn.textContent = 'Konumu Haritada Bul';
            }
        }

        document.getElementById('geocodeForm').addEventListener('submit', function (e) {
            e.preventDefault();
            searchLocation(addressInput.value);
        });

        document.querySelectorAll('.preset-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const q = btn.getAttribute('data-query');
                addressInput.value = q;
                searchLocation(q);
            });
        });

        document.getElementById('mapStyleSelect').addEventListener('change', function (e) {
            setMapStyle(e.target.value);
        });

        // Initial load
        searchLocation(addressInput.value);
    })();
</script>
@endpush
