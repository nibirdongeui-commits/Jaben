/*
 * driver.js - driver dashboard (US-09, US-10, US-11).
 * - Online switch (toggle_online.php). The server refuses "offline" during a ride.
 * - Position: click the map or use GPS (update_location.php). The matcher uses it.
 * - Current ride: asked for every 3 seconds (current_ride.php, SDD decision D3).
 * - One button walks the ride through MATCHED -> DRIVER_ARRIVED -> IN_PROGRESS -> COMPLETED
 *   (update_status.php; the server checks every move against state-trip.md).
 */

const user = requireUser('driver');
const POLL_MS = 3000;
const el = (id) => document.getElementById(id);
const pointText = (lat, lng) => lat.toFixed(5) + ', ' + lng.toFixed(5);

// The next status and the button text for each status (state-trip.md).
const NEXT = {
    MATCHED: { status: 'DRIVER_ARRIVED', label: "I've arrived at pickup" },
    DRIVER_ARRIVED: { status: 'IN_PROGRESS', label: 'Start trip' },
    IN_PROGRESS: { status: 'COMPLETED', label: 'Complete trip' },
};
const STATUS_TEXT = {
    MATCHED: 'Go to the pickup point',
    DRIVER_ARRIVED: 'Waiting for the passenger',
    IN_PROGRESS: 'On the trip',
};

const DHAKA = [23.7808, 90.4071];
const map = L.map('map').setView(DHAKA, 13);
// Same tiles as the passenger page (CARTO Voyager on OpenStreetMap data, see THIRD_PARTY.md).
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}.png?key=cb1_5kh3_1_3cfa2b04fe8c8073da972a92', {
    subdomains: 'abcd',
    maxNativeZoom: 18,
    maxZoom: 20,
    attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
}).addTo(map);

const carIcon = L.divIcon({ className: 'jb-car-marker', html: '🚗', iconSize: [30, 30], iconAnchor: [15, 15] });
let meMarker = null;
let rideLayers = [];
let shownRideId = null;
let currentRide = null;
let firstLoad = true;

function showMe(lat, lng) {
    if (lat === null || lng === null) return;
    if (!meMarker) {
        meMarker = L.marker([lat, lng], { icon: carIcon }).addTo(map).bindTooltip('You');
    } else {
        meMarker.setLatLng([lat, lng]);
    }
    el('my-location').textContent = pointText(lat, lng);
    el('my-location').classList.remove('jb-hint');
}

async function setLocation(lat, lng) {
    const result = await apiPost('/driver/update_location.php', { lat: lat, lng: lng });
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    showMe(result.data.lat, result.data.lng);
    showAlert('alert', 'Location updated', 'success');
}

map.on('click', (event) => setLocation(event.latlng.lat, event.latlng.lng));

el('gps-btn').addEventListener('click', () => {
    if (!navigator.geolocation) {
        showAlert('alert', 'This browser has no GPS. Click the map instead.', 'warning');
        return;
    }
    navigator.geolocation.getCurrentPosition(
        (pos) => setLocation(pos.coords.latitude, pos.coords.longitude),
        () => showAlert('alert', 'Could not read your GPS. Click the map instead.', 'warning')
    );
});

function showOnline(isOnline) {
    el('online-switch').checked = isOnline;
    el('online-label').textContent = isOnline ? 'Online: you can get rides' : 'Offline';
    el('online-label').classList.toggle('is-on', isOnline);
}

// US-09
el('online-switch').addEventListener('change', async () => {
    const wanted = el('online-switch').checked;
    const result = await apiPost('/driver/toggle_online.php', { is_online: wanted });
    if (!result.success) {
        showAlert('alert', result.message, 'warning');
        showOnline(!wanted);
        return;
    }
    showOnline(result.data.is_online);
    if (result.data.is_online && !meMarker) {
        showAlert('alert', 'You are online. Set your location on the map so passengers can find you.', 'warning');
    }
});

function drawRide(ride) {
    rideLayers.forEach((layer) => map.removeLayer(layer));
    rideLayers = [];
    if (!ride) return;
    const pickupLL = [ride.pickup_lat, ride.pickup_lng];
    const dropLL = [ride.dropoff_lat, ride.dropoff_lng];
    rideLayers.push(L.marker(pickupLL).addTo(map).bindTooltip('Pickup', { permanent: true }));
    rideLayers.push(L.marker(dropLL).addTo(map).bindTooltip('Drop-off', { permanent: true }));
    rideLayers.push(L.polyline([pickupLL, dropLL], { color: '#1B8A5A', dashArray: '6' }).addTo(map));
    const bounds = [pickupLL, dropLL];
    if (meMarker) bounds.push(meMarker.getLatLng());
    map.fitBounds(bounds, { padding: [60, 60] });
}

function renderRide(ride) {
    currentRide = ride;
    el('no-ride').classList.toggle('d-none', !!ride);
    el('ride-card').classList.toggle('d-none', !ride);
    if (!ride) {
        if (shownRideId !== null) drawRide(null);
        shownRideId = null;
        return;
    }
    if (ride.ride_id !== shownRideId) {
        drawRide(ride);
        if (shownRideId === null && !firstLoad) {
            showAlert('alert', 'New ride! Go to the pickup point.', 'success');
        }
        shownRideId = ride.ride_id;
    }
    el('ride-id').textContent = '#' + ride.ride_id;
    el('ride-passenger').textContent = ride.passenger_name;
    el('ride-status').textContent = STATUS_TEXT[ride.status] || ride.status;
    el('ride-pickup').textContent = ride.pickup_address;
    el('ride-dropoff').textContent = ride.dropoff_address;
    el('ride-distance').textContent = ride.distance_km.toFixed(2) + ' km';
    el('ride-time').textContent = ride.duration_min + ' min';
    el('ride-fare').textContent = money(ride.estimated_fare);
    const next = NEXT[ride.status];
    el('action-btn').classList.toggle('d-none', !next);
    if (next) el('action-btn').textContent = next.label;
}

async function refresh() {
    const result = await apiGet('/driver/current_ride.php');
    if (!result.success) return;
    const me = result.data.driver;
    showOnline(me.is_online);
    showMe(me.lat, me.lng);
    el('my-rating').textContent = '★ ' + Number(me.rating_avg).toFixed(2);
    renderRide(result.data.ride);
    firstLoad = false;
}

// US-11
el('action-btn').addEventListener('click', async () => {
    if (!currentRide || !NEXT[currentRide.status]) return;
    el('action-btn').disabled = true;
    const result = await apiPost('/driver/update_status.php', {
        ride_id: currentRide.ride_id,
        status: NEXT[currentRide.status].status,
    });
    el('action-btn').disabled = false;
    if (!result.success) {
        // e.g. the passenger cancelled a moment ago
        showAlert('alert', result.message, 'warning');
    } else if (result.data.status === 'COMPLETED') {
        showAlert('alert', 'Trip completed. Fare ' + money(result.data.final_fare), 'success');
    }
    refresh();
});

refresh();
setInterval(refresh, POLL_MS);
