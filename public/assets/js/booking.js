/*
 * booking.js - Passenger booking page.
 *
 * Features:
 * - Jaben service area validation
 * - Restricted map movement
 * - No repeated world maps
 * - Valid coordinates
 * - Fare estimation
 * - Driver matching
 * - Trip integration
 */

const user = requireUser('passenger');

// Default map center.
const DHAKA = [23.7808, 90.4071];

// Supported service area.
const SERVICE_BOUNDS = L.latLngBounds(
    [23.60, 90.20],
    [24.10, 90.65]
);

// Initialize Leaflet.
const map = L.map('map', {
    minZoom: 10,
    maxZoom: 20,
    maxBounds: SERVICE_BOUNDS,
    maxBoundsViscosity: 1.0,
    worldCopyJump: false
}).setView(DHAKA, 13);

// Existing CARTO map configuration.
const CARTO_KEY = 'cb1_5kh3_1_3cfa2b04fe8c8073da972a92';

L.tileLayer(
    'https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}.png?key='
        + CARTO_KEY,
    {
        subdomains: 'abcd',
        noWrap: true,
        minZoom: 10,
        maxNativeZoom: 18,
        maxZoom: 20,
        attribution:
            '&copy; OpenStreetMap contributors &copy; CARTO'
    }
).addTo(map);

// Booking state.
let pickup = null;
let dropoff = null;
let pickupMarker = null;
let dropoffMarker = null;
let line = null;

let estimateVersion = 0;
let bookingInProgress = false;

const el = (id) =>
    document.getElementById(id);

const pointText = (p) =>
    p[0].toFixed(5) +
    ', ' +
    p[1].toFixed(5);

// Handle map clicks.
map.on('click', (event) => {
    // No new points while a trip is active (tripRideId comes from trip.js).
    if (typeof tripRideId !== 'undefined' && tripRideId) return;

    if (bookingInProgress) {
        return;
    }

    // Normalize coordinates.
    const position = event.latlng.wrap();

    // Reject unsupported locations.
    if (!SERVICE_BOUNDS.contains(position)) {
        showAlert(
            'alert',
            'Please select a location inside the Jaben service area.'
        );
        return;
    }

    const point = [
        position.lat,
        position.lng
    ];

    // Select pickup.
    if (!pickup || (pickup && dropoff)) {

        clearPoints();

        pickup = point;

        pickupMarker = L.marker(
            point,
            {
                title: 'Pickup'
            }
        )
        .addTo(map)
        .bindTooltip(
            'Pickup',
            {
                permanent: true
            }
        );

        el('pickup-text').textContent =
            pointText(point);

        el('pickup-text').classList.remove(
            'jb-hint'
        );

    } else {

        // Select destination.
        dropoff = point;

        dropoffMarker = L.marker(
            point,
            {
                title: 'Drop-off'
            }
        )
        .addTo(map)
        .bindTooltip(
            'Drop-off',
            {
                permanent: true
            }
        );

        // Draw trip line.
        line = L.polyline(
            [pickup, dropoff],
            {
                color: '#1B8A5A',
                dashArray: '6'
            }
        ).addTo(map);

        el('dropoff-text').textContent =
            pointText(point);

        el('dropoff-text').classList.remove(
            'jb-hint'
        );

        estimateFare();
    }
});

// Clear pickup and destination.
function clearPoints() {

    if (bookingInProgress) {
        return;
    }

    // Invalidate previous fare requests.
    estimateVersion++;

    [
        pickupMarker,
        dropoffMarker,
        line
    ].forEach((layer) => {
        if (layer) {
            map.removeLayer(layer);
        }
    });

    pickup = null;
    dropoff = null;
    pickupMarker = null;
    dropoffMarker = null;
    line = null;

    el('pickup-text').textContent =
        'click the map';

    el('dropoff-text').textContent =
        'click the map again';

    el('pickup-text').classList.add(
        'jb-hint'
    );

    el('dropoff-text').classList.add(
        'jb-hint'
    );

    el('fare-box').classList.add(
        'd-none'
    );

    el('driver-box').classList.add(
        'd-none'
    );

    el('book-btn').disabled = true;

    hideAlert('alert');
}

// Clear button.
el('clear-btn').addEventListener(
    'click',
    clearPoints
);

// Prepare API request.
function tripBody() {
    return {
        pickup_lat: pickup[0],
        pickup_lng: pickup[1],
        dropoff_lat: dropoff[0],
        dropoff_lng: dropoff[1]
    };
}

// Calculate estimated fare.
async function estimateFare() {

    if (!pickup || !dropoff) {
        return;
    }

    hideAlert('alert');

    el('book-btn').disabled = true;

    el('fare-box').classList.add(
        'd-none'
    );

    const requestVersion =
        ++estimateVersion;

    // Validate both locations.
    if (
        !SERVICE_BOUNDS.contains(pickup) ||
        !SERVICE_BOUNDS.contains(dropoff)
    ) {
        showAlert(
            'alert',
            'Pickup or destination is outside the Jaben service area.'
        );

        return;
    }

    let result;

    try {

        result = await apiPost(
            '/passenger/estimate_fare.php',
            tripBody()
        );

    } catch (error) {

        if (
            requestVersion !==
            estimateVersion
        ) {
            return;
        }

        showAlert(
            'alert',
            'Unable to calculate fare. Please try again.'
        );

        return;
    }

    // Ignore outdated responses.
    if (
        requestVersion !==
        estimateVersion
    ) {
        return;
    }

    // Handle API errors.
    if (!result.success) {

        showAlert(
            'alert',
            result.message
        );

        return;
    }

    const fare = result.data;
    const parts = fare.breakdown;

    el('fare-distance').textContent =
        Number(fare.distance_km)
            .toFixed(2) + ' km';

    el('fare-time').textContent =
        fare.duration_min + ' min';

    el('fare-base').textContent =
        money(parts.base);

    el('fare-distance-part').textContent =
        money(parts.distance_part);

    el('fare-time-part').textContent =
        money(parts.time_part);

    el('fare-surge-label').textContent =
        'Surge x' +
        Number(parts.surge).toFixed(1);

    el('fare-surge-part').textContent =
        money(parts.surge_part);

    el('fare-total').textContent =
        money(fare.estimated_fare);

    el('surge-warning').classList.toggle(
        'd-none',
        Number(parts.surge) <= 1.0
    );

    el('fare-box').classList.remove(
        'd-none'
    );

    el('book-btn').disabled = false;
}

// Book ride.
el('book-btn').addEventListener(
    'click',
    async () => {

        if (
            bookingInProgress ||
            !pickup ||
            !dropoff ||
            el('fare-box').classList.contains('d-none')
        ) {
            return;
        }

        // Reject unsupported locations.
        if (
            !SERVICE_BOUNDS.contains(pickup) ||
            !SERVICE_BOUNDS.contains(dropoff)
        ) {

            showAlert(
                'alert',
                'Pickup or destination is outside the Jaben service area.'
            );

            el('book-btn').disabled = true;

            return;
        }

        hideAlert('alert');

        bookingInProgress = true;

        el('book-btn').disabled = true;
        el('clear-btn').disabled = true;

        el('searching').classList.remove(
            'd-none'
        );

        const body = tripBody();

        // Store coordinates as address text.
        body.pickup_address =
            pointText(pickup);

        body.dropoff_address =
            pointText(dropoff);

        let result;

        try {

            result = await apiPost(
                '/passenger/book_ride.php',
                body
            );

        } catch (error) {

            showAlert(
                'alert',
                'Unable to book ride. Please try again.'
            );

            el('book-btn').disabled = false;

            return;

        } finally {

            bookingInProgress = false;

            el('clear-btn').disabled = false;

            el('searching').classList.add(
                'd-none'
            );
        }

        // Handle failed booking.
        if (!result.success) {

            showAlert(
                'alert',
                result.message
            );

            el('book-btn').disabled = false;

            return;
        }

        // No nearby driver.
        if (!result.data.driver) {

            showAlert(
                'alert',
                'No driver found nearby. Please try again in a moment.',
                'warning'
            );

            el('book-btn').disabled = false;

            return;
        }

        // Display matched driver details.
        const d = result.data.driver;

        el('driver-name').textContent =
            d.full_name;

        el('driver-rating').textContent =
            '★ ' +
            Number(d.rating_avg).toFixed(2);

        el('driver-vehicle').textContent =
            d.vehicle_model;

        el('driver-plate').textContent =
            d.plate_number;

        el('driver-eta').textContent =
            d.eta_min;

        el('driver-box').classList.remove(
            'd-none'
        );

        showAlert(
            'alert',
            'Ride booked! Fare ' +
            money(result.data.estimated_fare),
            'success'
        );

        // Start existing trip panel.
        startTrip(result.data.ride_id);
    }
);
