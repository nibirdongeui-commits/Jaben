/*
 * booking.js - passenger booking page (US-02, US-03, US-04, US-05).
 * Flow: click pickup -> click drop-off -> fare appears -> Book (3 clicks, NFR-USE-01).
 * See docs/design/activity-booking.md and docs/design/wireframes.md section 3.
 */
 
const user = requireUser('passenger');
 
const DHAKA = [23.7808, 90.4071];
const map = L.map('map').setView(DHAKA, 13);
// Map style: CARTO "Voyager" (clean, Google-Maps-like look), built on OpenStreetMap data.
// Free key for student projects: https://carto.com/basemaps/apikey (paste it below).
const CARTO_KEY = 'cb1_5kh3_1_3cfa2b04fe8c8073da972a92';
L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}.png?key=' + CARTO_KEY, {
    subdomains: 'abcd',
    maxNativeZoom: 18,
    maxZoom: 20,
    attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
}).addTo(map);
 
let pickup = null;      // [lat, lng]
let dropoff = null;
let pickupMarker = null;
let dropoffMarker = null;
let line = null;
 
const el = (id) => document.getElementById(id);
const pointText = (p) => p[0].toFixed(5) + ', ' + p[1].toFixed(5);
 
map.on('click', (event) => {
    const point = [event.latlng.lat, event.latlng.lng];
    if (!pickup || (pickup && dropoff)) {
        clearPoints();
        pickup = point;
        pickupMarker = L.marker(point, { title: 'Pickup' }).addTo(map).bindTooltip('Pickup', { permanent: true });
        el('pickup-text').textContent = pointText(point);
        el('pickup-text').classList.remove('jb-hint');
    } else {
        dropoff = point;
        dropoffMarker = L.marker(point, { title: 'Drop-off' }).addTo(map).bindTooltip('Drop-off', { permanent: true });
        line = L.polyline([pickup, dropoff], { color: '#1B8A5A', dashArray: '6' }).addTo(map);
        el('dropoff-text').textContent = pointText(point);
        el('dropoff-text').classList.remove('jb-hint');
        estimateFare();
    }
});
 
function clearPoints() {
    [pickupMarker, dropoffMarker, line].forEach((layer) => layer && map.removeLayer(layer));
    pickup = dropoff = pickupMarker = dropoffMarker = line = null;
    el('pickup-text').textContent = 'click the map';
    el('dropoff-text').textContent = 'click the map again';
    el('pickup-text').classList.add('jb-hint');
    el('dropoff-text').classList.add('jb-hint');
    el('fare-box').classList.add('d-none');
    el('driver-box').classList.add('d-none');
    el('book-btn').disabled = true;
    hideAlert('alert');
}
 
el('clear-btn').addEventListener('click', clearPoints);
 
function tripBody() {
    return {
        pickup_lat: pickup[0], pickup_lng: pickup[1],
        dropoff_lat: dropoff[0], dropoff_lng: dropoff[1],
    };
}
 
// FR-PAS-02, FR-PAS-03, FR-SURGE-03
async function estimateFare() {
    hideAlert('alert');
    const result = await apiPost('/passenger/estimate_fare.php', tripBody());
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    const fare = result.data;
    const parts = fare.breakdown;
    el('fare-distance').textContent = fare.distance_km.toFixed(2) + ' km';
    el('fare-time').textContent = fare.duration_min + ' min';
    el('fare-base').textContent = money(parts.base);
    el('fare-distance-part').textContent = money(parts.distance_part);
    el('fare-time-part').textContent = money(parts.time_part);
    el('fare-surge-label').textContent = 'Surge x' + Number(parts.surge).toFixed(1);
    el('fare-surge-part').textContent = money(parts.surge_part);
    el('fare-total').textContent = money(fare.estimated_fare);
    el('surge-warning').classList.toggle('d-none', parts.surge <= 1.0);
    el('fare-box').classList.remove('d-none');
    el('book-btn').disabled = false;
}
 
// FR-PAS-04, FR-PAS-05
el('book-btn').addEventListener('click', async () => {
    if (!pickup || !dropoff) return;
    hideAlert('alert');
    el('book-btn').disabled = true;
    el('searching').classList.remove('d-none');
 
    const body = tripBody();
    // No address lookup in v1.0: the coordinates are stored as the address text.
    body.pickup_address = pointText(pickup);
    body.dropoff_address = pointText(dropoff);
    const result = await apiPost('/passenger/book_ride.php', body);
 
    el('searching').classList.add('d-none');
 
    if (!result.success) {
        showAlert('alert', result.message);
        el('book-btn').disabled = false;
        return;
    }
    if (!result.data.driver) {
        // FR-MATCH-06
        showAlert('alert', 'No driver found nearby. Please try again in a moment.', 'warning');
        el('book-btn').disabled = false;
        return;
    }
 
    const d = result.data.driver;
    el('driver-name').textContent = d.full_name;
    el('driver-rating').textContent = '★ ' + Number(d.rating_avg).toFixed(2);
    el('driver-vehicle').textContent = d.vehicle_model;
    el('driver-plate').textContent = d.plate_number;
    el('driver-eta').textContent = d.eta_min;
    el('driver-box').classList.remove('d-none');
    showAlert('alert', 'Ride booked! Fare ' + money(result.data.estimated_fare), 'success');
    // Day 4: the trip panel takes over from here (trip.js).
    startTrip(result.data.ride_id);
});
 