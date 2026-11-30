/*
 * fare.c - Fare calculation logic for Jaben? (FR-13)
 * Kept separate from main() so it can be unit tested.
 */
#include <math.h>
#include "fare.h"

static int is_valid_number(double x)
{
    return !isnan(x) && !isinf(x);
}

int calculate_fare(double distance_km, double duration_min,
                   double base_fare, double per_km, double per_min,
                   double surge, double *out_fare)
{
    double fare;

    if (!is_valid_number(distance_km) || !is_valid_number(duration_min) ||
        !is_valid_number(base_fare) || !is_valid_number(per_km) ||
        !is_valid_number(per_min) || !is_valid_number(surge)) {
        return FARE_ERR_NOT_A_NUMBER;
    }

    if (distance_km < 0 || duration_min < 0 || base_fare < 0 ||
        per_km < 0 || per_min < 0) {
        return FARE_ERR_NEGATIVE;
    }

    if (surge < FARE_MIN_SURGE || surge > FARE_MAX_SURGE) {
        return FARE_ERR_SURGE_RANGE;
    }

    fare = (base_fare + per_km * distance_km + per_min * duration_min) * surge;
    *out_fare = round(fare * 100.0) / 100.0;
    return FARE_OK;
}

const char *fare_error_message(int status)
{
    switch (status) {
    case FARE_OK:
        return "ok";
    case FARE_ERR_NOT_A_NUMBER:
        return "All arguments must be numbers";
    case FARE_ERR_NEGATIVE:
        return "Distance, duration and rates cannot be negative";
    case FARE_ERR_SURGE_RANGE:
        return "Surge must be between 1.0 and 5.0";
    default:
        return "Unknown error";
    }
}
