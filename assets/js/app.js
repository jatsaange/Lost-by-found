(function() {
    const $ = s => document.querySelector(s);
    const menu = $('.menu-btn'),
        nav = $('.nav');
    if (menu) menu.onclick = () => nav.classList.toggle('open');
    document.querySelectorAll('[data-share-url]').forEach(btn => btn.addEventListener('click', async() => {
        const u = btn.dataset.shareUrl;
        if (navigator.share) { try { await navigator.share({ title: 'Find Lost Items', url: u }) } catch (e) {} } else {
            await navigator.clipboard.writeText(location.origin + u);
            btn.textContent = 'Link copied';
            setTimeout(() => btn.textContent = 'Share', 1500)
        }
    }));
    if ($('#qrcode')) new QRCode($('#qrcode'), { text: location.href, width: 150, height: 150 });
    if ($('#platform-qr')) new QRCode($('#platform-qr'), { text: location.origin + '/find_lost_items/', width: 180, height: 180 });

    function setupReportMap() {
        const mapEl = $('#report-map');
        if (!mapEl || typeof L === 'undefined') return;
        const lat = $('#latitude'),
            lng = $('#longitude'),
            status = $('#report-map-status');
        const map = L.map(mapEl).setView([parseFloat(lat.value), parseFloat(lng.value)], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);
        let marker = L.marker([lat.value, lng.value], { draggable: true }).addTo(map);

        function set(p) {
            lat.value = p.lat.toFixed(7);
            lng.value = p.lng.toFixed(7);
            marker.setLatLng(p);
            status.textContent = 'Location selected: ' + lat.value + ', ' + lng.value
        }
        map.on('click', e => set(e.latlng));
        marker.on('dragend', () => set(marker.getLatLng()));
        const b = $('#report-gps');
        if (b) b.onclick = () => navigator.geolocation ? navigator.geolocation.getCurrentPosition(pos => {
            const p = { lat: pos.coords.latitude, lng: pos.coords.longitude };
            map.setView(p, 16);
            set(p);
        }, () => status.textContent = 'GPS permission was not granted.') : null;
    }
    setupReportMap();

    function setupRoute() {
        const el = $('#map');
        if (!el || typeof L === 'undefined') return;
        const dest = [parseFloat(el.dataset.lat), parseFloat(el.dataset.lng)],
            map = L.map(el).setView(dest, 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);
        L.marker(dest).addTo(map).bindPopup('Found item area').openPopup();
        let routeControl = null,
            startMarker = null,
            status = $('#gps-status');

        function route(start) {
            if (startMarker) startMarker.remove();
            startMarker = L.marker(start).addTo(map).bindPopup('Your starting point').openPopup();
            if (routeControl) map.removeControl(routeControl);
            routeControl = L.Routing.control({ waypoints: [L.latLng(start[0], start[1]), L.latLng(dest[0], dest[1])], routeWhileDragging: false, showAlternatives: true, addWaypoints: false, fitSelectedRoutes: true, createMarker: () => null }).addTo(map);
            status.textContent = 'Route ready.'
        }
        map.on('click', e => route([e.latlng.lat, e.latlng.lng]));
        const use = $('#use-location');
        if (use) use.onclick = () => navigator.geolocation ? navigator.geolocation.getCurrentPosition(pos => route([pos.coords.latitude, pos.coords.longitude]), () => status.textContent = 'GPS permission was not granted.') : null;
        const clear = $('#clear-route');
        if (clear) clear.onclick = () => {
            if (routeControl) map.removeControl(routeControl);
            if (startMarker) startMarker.remove();
            status.textContent = 'Choose your position on the map or use GPS.'
        };
    }
    setupRoute();
})();