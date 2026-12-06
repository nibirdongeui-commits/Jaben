/*
 * fare.c - Fare calculation logic for Jaben (FR-FARE-01 to FR-FARE-05, FR-SURGE-01)
 * Kept separate from main() so it can be unit tested.
 */
#include <math.h>
#include "fare.h"

static int is_valid_number(double x)
{
    return !isnan(x) && !isinf(x);
}

static double round2(double x)
{
    /* "+ 0.0" turns -0.00 into 0.00, so the output never shows "-0.00" */
    return round(x * 100.0) / 100.0 + 0.0;
}

static int check_inputs(double distance_km, double duration_min,
                        double base_fare, double per_km, double per_min,
                        double surge)
{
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
    return FARE_OK;
}

int calculate_fare_parts(double distance_km, double duration_min,
                         double base_fare, double per_km, double per_min,
                         double surge, struct FareParts *out)
{
    double subtotal;
    int status = check_inputs(distance_km, duration_min, base_fare, per_km, per_min, surge);

    if (status != FARE_OK) {
        return status;
    }

    out->base = round2(base_fare);
    out->distance_part = round2(per_km * distance_km);
    out->time_part = round2(per_min * duration_min);
    out->surge = surge;
    subtotal = out->base + out->distance_part + out->time_part;
    out->total = round2(subtotal * surge);
    /* The surge part is whatever is left, so the parts always add up to the total. */
    out->surge_part = round2(out->total - subtotal);
    return FARE_OK;
}

int calculate_fare(double distance_km, double duration_min,
                   double base_fare, double per_km, double per_min,
                   double surge, double *out_fare)
{
    struct FareParts parts;
    int status = calculate_fare_parts(distance_km, duration_min, base_fare,
                                      per_km, per_min, surge, &parts);
    if (status == FARE_OK) {
        *out_fare = parts.total;
    }
    return status;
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
