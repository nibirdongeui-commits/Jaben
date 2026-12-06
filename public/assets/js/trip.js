/*
 * trip.js - passenger trip panel (US-05 to US-08, FR-PAS-05 to FR-PAS-08).
 * After booking, the panel asks the server for the ride status every 3 seconds
 * (polling, SDD decision D3), shows the driver on the map, lets the passenger
 * cancel before the driver arrives, and shows the rating form when the trip ends.
 * Uses map, clearPoints() and el() from booking.js, so it is loaded after it.
 */

const POLL_MS = 3000;
const STATUS_TEXT = {
    REQUESTED: 'Looking for a driver...',
    MATCHED: 'Your driver is on the way.',
    DRIVER_ARRIVED: 'Your driver has arrived at the pickup point.',
    IN_PROGRESS: 'On the way to your drop-off.',
    COMPLETED: 'You have arrived. Thank you for riding with Jaben!',
    CANCELLED: 'This ride was cancelled.',
};
const STEP_ORDER = ['MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS', 'COMPLETED'];

let tripRideId = null;
let tripTimer = null;
let tripLayers = [];
let driverMarker = null;
let chosenScore = 0;

const carIcon = L.divIcon({ className: 'jb-car-marker', html: '🚗', iconSize: [30, 30], iconAnchor: [15, 15] });

function startTrip(rideId) {
    tripRideId = rideId;
    el('book-section').classList.add('d-none');
    el('panel-title').textContent = 'Your trip';
    el('panel-hint').classList.add('d-none');
    el('trip-box').classList.remove('d-none');
    el('trip-id').textContent = '#' + rideId;
    refreshTrip();
    clearInterval(tripTimer);
    tripTimer = setInterval(refreshTrip, POLL_MS);
}

function stopPolling() {
    clearInterval(tripTimer);
    tripTimer = null;
}

async function refreshTrip() {
    if (!tripRideId) return;
    const result = await apiGet('/passenger/ride_status.php?ride_id=' + tripRideId);
    if (!result.success) {
        showAlert('alert', result.message);
        return;
    }
    renderTrip(result.data);
}

function renderTrip(ride) {
    el('trip-status-text').textContent = STATUS_TEXT[ride.status] || ride.status;
    el('trip-pickup').textContent = ride.pickup_address;
    el('trip-dropoff').textContent = ride.dropoff_address;

    // Steps: everything up to the current status is "done".
    const current = STEP_ORDER.indexOf(ride.status);
    document.querySelectorAll('.jb-trip-steps li').forEach((li, i) => {
        li.classList.toggle('is-done', current >= 0 && i < current);
        li.classList.toggle('is-current', i === current);
    });
    el('trip-box').classList.toggle('is-cancelled', ride.status === 'CANCELLED');

    if (ride.driver) {
        el('trip-driver').classList.remove('d-none');
        el('trip-driver-name').textContent = ride.driver.full_name;
        el('trip-driver-rating').textContent = '★ ' + Number(ride.driver.rating_avg).toFixed(2);
        el('trip-driver-vehicle').textContent = ride.driver.vehicle_model;
        el('trip-driver-plate').textContent = ride.driver.plate_number;
    }

    const done = ride.status === 'COMPLETED';
    el('trip-fare-label').textContent = done ? 'Final fare' : 'Estimated fare';
    el('trip-fare').textContent = money(done && ride.final_fare !== null ? ride.final_fare : ride.estimated_fare);

    // FR-PAS-07: cancel only in REQUESTED or MATCHED.
    el('cancel-btn').classList.toggle('d-none', !['REQUESTED', 'MATCHED'].includes(ride.status));

    drawTripMap(ride);

    if (done || ride.status === 'CANCELLED') {
        stopPolling();
        el('rating-form').classList.toggle('d-none', !(done && !ride.rated));
        el('new-ride-btn').classList.toggle('d-none', done && !ride.rated);
    }
}

function drawTripMap(ride) {
    if (tripLayers.length === 0) {
        clearPoints(); // remove the booking markers, the trip draws its own
        const pickupLL = [ride.pickup_lat, ride.pickup_lng];
        const dropLL = [ride.dropoff_lat, ride.dropoff_lng];
        tripLayers.push(L.marker(pickupLL).addTo(map).bindTooltip('Pickup', { permanent: true }));
        tripLayers.push(L.marker(dropLL).addTo(map).bindTooltip('Drop-off', { permanent: true }));
        tripLayers.push(L.polyline([pickupLL, dropLL], { color: '#1B8A5A', dashArray: '6' }).addTo(map));
        map.fitBounds([pickupLL, dropLL], { padding: [60, 60] });
    }
    if (ride.driver && ride.driver.lat !== null && ride.status !== 'COMPLETED' && ride.status !== 'CANCELLED') {
        const ll = [ride.driver.lat, ride.driver.lng];
        if (!driverMarker) {
            driverMarker = L.marker(ll, { icon: carIcon }).addTo(map).bindTooltip('Driver');
        } else {
            driverMarker.setLatLng(ll);
        }
    } else if (driverMarker) {
        map.removeLayer(driverMarker);
        driverMarker = null;
    }
}

// FR-PAS-07
el('cancel-btn').addEventListener('click', async () => {
    if (!confirmCancel()) return;
    const result = await apiPost('/passenger/cancel_ride.php', { ride_id: tripRideId });
    if (!result.success) {
        showAlert('alert', result.message);
    }
    refreshTrip();
});

// A second click within 4 seconds confirms (no browser pop-up).
let cancelArmed = false;
function confirmCancel() {
    if (cancelArmed) return true;
    cancelArmed = true;
    el('cancel-btn').textContent = 'Tap again to cancel';
    setTimeout(() => {
        cancelArmed = false;
        el('cancel-btn').textContent = 'Cancel ride';
    }, 4000);
    return false;
}

// FR-PAS-08: star rating 1 to 5
document.querySelectorAll('.jb-stars button').forEach((star) => {
    star.addEventListener('click', () => {
        chosenScore = Number(star.dataset.score);
        document.querySelectorAll('.jb-stars button').forEach((s) => {
            s.classList.toggle('is-on', Number(s.dataset.score) <= chosenScore);
            s.setAttribute('aria-checked', Number(s.dataset.score) === chosenScore ? 'true' : 'false');
        });
        el('rating-btn').disabled = false;
    });
});

el('rating-form').addEventListener('submit', async (event) => {
    event.preventDefault();
    el('rating-btn').disabled = true;
    const result = await apiPost('/passenger/rate_driver.php', {
        ride_id: tripRideId,
        score: chosenScore,
        comment: el('rating-comment').value.trim(),
    });
    if (!result.success) {
        showAlert('alert', result.message);
        el('rating-btn').disabled = false;
        return;
    }
    showAlert('alert', 'Thank you! Driver rating is now ★ ' + Number(result.data.new_rating_avg).toFixed(2), 'success');
    el('rating-form').classList.add('d-none');
    el('new-ride-btn').classList.remove('d-none');
});

// Back to booking
el('new-ride-btn').addEventListener('click', () => {
    stopPolling();
    tripLayers.forEach((layer) => map.removeLayer(layer));
    tripLayers = [];
    if (driverMarker) map.removeLayer(driverMarker);
    driverMarker = null;
    tripRideId = null;
    chosenScore = 0;
    document.querySelectorAll('.jb-stars button').forEach((s) => s.classList.remove('is-on'));
    el('rating-comment').value = '';
    el('rating-btn').disabled = true;
    el('trip-driver').classList.add('d-none');
    el('new-ride-btn').classList.add('d-none');
    el('rating-form').classList.add('d-none');
    el('trip-box').classList.add('d-none');
    el('book-section').classList.remove('d-none');
    el('panel-title').textContent = 'Where to?';
    el('panel-hint').classList.remove('d-none');
    clearPoints();
    map.setView(DHAKA, 13);
});

// After a page reload: continue an active ride, or ask for a rating that is still missing.
(async function resumeTrip() {
    const result = await apiGet('/passenger/ride_status.php');
    if (!result.success || !result.data) return;
    const ride = result.data;
    const active = ['REQUESTED', 'MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS'].includes(ride.status);
    if (active || (ride.status === 'COMPLETED' && !ride.rated)) {
        startTrip(ride.ride_id);
    }
})();
