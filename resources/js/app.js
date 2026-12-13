import L from 'leaflet';
import markerIcon2x from 'leaflet/dist/images/marker-icon-2x.png';
import markerIcon from 'leaflet/dist/images/marker-icon.png';
import markerShadow from 'leaflet/dist/images/marker-shadow.png';

// Fix Leaflet default marker icon paths when bundled with Vite
delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: markerIcon2x,
    iconUrl: markerIcon,
    shadowUrl: markerShadow,
});

window.L = L;

window.RoadResQMap = {
    /**
     * Initialize interactive Leaflet + OpenStreetMap picker with auto-center to user's current GPS location (like Google Maps)
     * and Nominatim reverse geocoding into Provinsi Lampung Regency -> District dropdowns.
     */
    initReportPicker(config) {
        const container = document.getElementById(config.mapId);
        if (!container) return;

        const defaultLat = Number(config.defaultLat ?? -5.4292);
        const defaultLng = Number(config.defaultLng ?? 105.2610);
        const defaultZoom = Number(config.defaultZoom ?? 11);
        const userZoom = Number(config.userZoom ?? 16);

        const latInput = document.getElementById(config.latInputId);
        const lngInput = document.getElementById(config.lngInputId);
        const regencySelect = document.getElementById(config.regencySelectId);
        const districtSelect = document.getElementById(config.districtSelectId);
        const detectionSourceInput = document.getElementById(config.detectionSourceInputId);
        const addressInput = document.getElementById(config.addressInputId);
        const statusEl = document.getElementById(config.statusElementId);
        const locateBtn = document.getElementById(config.locateBtnId);

        const hasPreset = latInput?.value && lngInput?.value;
        const startLat = hasPreset ? Number(latInput.value) : defaultLat;
        const startLng = hasPreset ? Number(lngInput.value) : defaultLng;

        const map = L.map(container).setView([startLat, startLng], hasPreset ? userZoom : defaultZoom);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(map);

        let marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);
        let geocodeTimer = null;

        const setStatus = (text, tone = 'info') => {
            if (!statusEl) return;
            statusEl.textContent = text;
            statusEl.className = 'text-xs px-3 py-2 rounded-lg border ' + (
                tone === 'success'
                    ? 'bg-emerald-50 text-emerald-800 border-emerald-200'
                    : tone === 'warn'
                        ? 'bg-amber-50 text-amber-800 border-amber-200'
                        : 'bg-sky-50 text-sky-800 border-sky-200'
            );
        };

        const loadDistricts = async (regencyId, selectedDistrictId = null) => {
            if (!districtSelect) return;
            if (!regencyId) {
                districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                return;
            }
            districtSelect.innerHTML = '<option value="">Memuat kecamatan...</option>';
            try {
                const res = await fetch(`${config.districtsUrlBase}/${regencyId}/districts`, {
                    headers: { Accept: 'application/json' },
                });
                const json = await res.json();
                const items = json.data || [];
                districtSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                for (const d of items) {
                    const opt = document.createElement('option');
                    opt.value = String(d.id);
                    opt.textContent = d.name;
                    if (selectedDistrictId && String(d.id) === String(selectedDistrictId)) {
                        opt.selected = true;
                    }
                    districtSelect.appendChild(opt);
                }
            } catch {
                districtSelect.innerHTML = '<option value="">Gagal memuat kecamatan</option>';
            }
        };

        const reverseGeocode = (lat, lng) => {
            clearTimeout(geocodeTimer);
            geocodeTimer = setTimeout(async () => {
                setStatus('Mendeteksi Kabupaten/Kota dan Kecamatan dari titik peta (Nominatim)...', 'info');
                try {
                    const url = `${config.reverseGeocodeUrl}?lat=${encodeURIComponent(lat)}&lng=${encodeURIComponent(lng)}`;
                    const res = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (!res.ok) throw new Error('Reverse geocode error');
                    const data = await res.json();

                    if (data.regency_id && regencySelect) {
                        regencySelect.value = String(data.regency_id);
                        await loadDistricts(data.regency_id, data.district_id);
                    }

                    if (data.detected) {
                        if (detectionSourceInput) detectionSourceInput.value = 'auto';
                        setStatus(data.message, 'success');
                    } else {
                        if (detectionSourceInput) detectionSourceInput.value = 'manual';
                        setStatus(data.message || 'Silakan pilih Kabupaten/Kota dan Kecamatan secara manual.', 'warn');
                    }

                    if (addressInput && !addressInput.value.trim() && data.suggested_address) {
                        addressInput.placeholder = data.suggested_address;
                    }
                } catch {
                    if (detectionSourceInput) detectionSourceInput.value = 'manual';
                    setStatus('Deteksi otomatis tidak tersedia. Silakan pilih Kabupaten/Kota dan Kecamatan secara manual.', 'warn');
                }
            }, 550);
        };

        const updatePoint = (lat, lng, pan = false, zoom = null, shouldGeocode = true) => {
            const fixedLat = Number(lat).toFixed(6);
            const fixedLng = Number(lng).toFixed(6);

            marker.setLatLng([lat, lng]);
            if (latInput) latInput.value = fixedLat;
            if (lngInput) lngInput.value = fixedLng;

            if (pan) {
                map.setView([lat, lng], zoom ?? Math.max(map.getZoom(), userZoom));
            }
            if (shouldGeocode) {
                reverseGeocode(fixedLat, fixedLng);
            }
        };

        // Click on map to pick damage point
        map.on('click', (e) => {
            updatePoint(e.latlng.lat, e.latlng.lng, false, null, true);
        });

        // Drag pin to refine damage point
        marker.on('dragend', () => {
            const pos = marker.getLatLng();
            updatePoint(pos.lat, pos.lng, false, null, true);
        });

        // Manual lat/lng input sync
        const syncFromInputs = () => {
            const lat = parseFloat(latInput?.value);
            const lng = parseFloat(lngInput?.value);
            if (!Number.isNaN(lat) && !Number.isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                updatePoint(lat, lng, true, Math.max(map.getZoom(), 15), true);
            }
        };
        latInput?.addEventListener('change', syncFromInputs);
        lngInput?.addEventListener('change', syncFromInputs);

        // Manual dropdown changes mark detection source as manual
        regencySelect?.addEventListener('change', async () => {
            if (detectionSourceInput) detectionSourceInput.value = 'manual';
            await loadDistricts(regencySelect.value);
        });
        districtSelect?.addEventListener('change', () => {
            if (detectionSourceInput) detectionSourceInput.value = 'manual';
        });

        // Geolocation helper (auto-center like Google Maps)
        const locateUser = (isInitialAuto = false) => {
            if (!navigator.geolocation) {
                setStatus('Browser tidak mendukung GPS. Peta diarahkan ke Provinsi Lampung — silakan klik titik lokasi kejadian.', 'warn');
                if (isInitialAuto && !hasPreset) {
                    updatePoint(defaultLat, defaultLng, true, defaultZoom, false);
                }
                return;
            }

            setStatus('Mengambil koordinat lokasi Anda saat ini...', 'info');
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    updatePoint(position.coords.latitude, position.coords.longitude, true, userZoom, true);
                },
                () => {
                    setStatus('Izin lokasi tidak aktif. Peta diarahkan ke pusat Provinsi Lampung — klik atau geser pin untuk memilih lokasi kejadian.', 'warn');
                    if (isInitialAuto && !hasPreset) {
                        map.setView([defaultLat, defaultLng], defaultZoom);
                    }
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 30000 }
            );
        };

        locateBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            locateUser(false);
        });

        // Immediately auto-center to user's current location when map opens (unless validation old() values exist)
        if (!hasPreset) {
            locateUser(true);
        } else {
            setStatus('Koordinat siap. Anda dapat mengklik atau menggeser pin di peta untuk menyesuaikan lokasi.', 'info');
        }
    },

    /**
     * Initialize read-only Leaflet + OpenStreetMap detail map for viewing report location.
     */
    initDetailMap(elementId, lat, lng, popupText = '') {
        const container = document.getElementById(elementId);
        if (!container) return;

        const map = L.map(container).setView([Number(lat), Number(lng)], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
        }).addTo(map);

        const marker = L.marker([Number(lat), Number(lng)]).addTo(map);
        if (popupText) {
            marker.bindPopup(popupText).openPopup();
        }
    },
};

function initSidebar() {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openBtn = document.getElementById('sidebar-open-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');
    const collapseBtn = document.getElementById('sidebar-collapse-btn');

    if (!sidebar) return;

    const openMobileSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        backdrop?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        openBtn?.setAttribute('aria-expanded', 'true');
    };

    const closeMobileSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        backdrop?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        openBtn?.setAttribute('aria-expanded', 'false');
    };

    openBtn?.addEventListener('click', openMobileSidebar);
    closeBtn?.addEventListener('click', closeMobileSidebar);
    backdrop?.addEventListener('click', closeMobileSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
            closeMobileSidebar();
        }
    });

    collapseBtn?.addEventListener('click', () => {
        const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('roadresq_sidebar_collapsed', isCollapsed ? '1' : '0');
        } catch {
            // Ignore storage access errors
        }
        setTimeout(() => {
            window.dispatchEvent(new Event('resize'));
        }, 220);
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const showIcon = btn.querySelector('[data-eye-show]');
            const hideIcon = btn.querySelector('[data-eye-hide]');
            showIcon?.classList.toggle('hidden', isPassword);
            hideIcon?.classList.toggle('hidden', !isPassword);
        });
    });
}

function initFlashAlerts() {
    document.querySelectorAll('[data-flash]').forEach((alertEl) => {
        const duration = Number(alertEl.getAttribute('data-flash-duration')) || 4000;
        let timerId = null;

        const dismiss = () => {
            if (!alertEl.isConnected) return;
            alertEl.classList.add('opacity-0', '-translate-y-1', 'pointer-events-none');
            setTimeout(() => {
                alertEl.remove();
            }, 300);
        };

        const startTimer = (delay) => {
            clearTimeout(timerId);
            timerId = setTimeout(dismiss, delay);
        };

        alertEl.addEventListener('mouseenter', () => {
            clearTimeout(timerId);
        });

        alertEl.addEventListener('mouseleave', () => {
            startTimer(1500);
        });

        startTimer(duration);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initPasswordToggles();
    initFlashAlerts();
});
