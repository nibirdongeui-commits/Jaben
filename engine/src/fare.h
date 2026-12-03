/*
 * fare.h - Fare calculation logic for Jaben (FR-FARE-01 to FR-FARE-05, FR-SURGE-01)
 *
 * Formula:
 *   fare = (base_fare + per_km * distance_km + per_min * duration_min) * surge
 *   rounded to 2 decimal places.
 *
 * Valid input partitions (used for testing):
 *   - every amount must be a finite number >= 0
 *   - surge must be between 1.0 and 5.0 (no discount, capped surge)
 */
#ifndef JABEN_FARE_H
#define JABEN_FARE_H

#ifdef __cplusplus
extern "C" {
#endif

#define FARE_MIN_SURGE 1.0
#define FARE_MAX_SURGE 5.0

enum FareStatus {
    FARE_OK = 0,
    FARE_ERR_NOT_A_NUMBER = 1,
    FARE_ERR_NEGATIVE = 2,
    FARE_ERR_SURGE_RANGE = 3
};

/* Calculates the fare. Returns FARE_OK and writes the result to *out_fare,
 * or returns an error code and leaves *out_fare unchanged. */
int calculate_fare(double distance_km, double duration_min,
                   double base_fare, double per_km, double per_min,
                   double surge, double *out_fare);

/* The parts of a fare, for the breakdown shown to the passenger (FR-FARE-05).
 * base + distance_part + time_part + surge_part = total (all rounded to 2 decimals). */
struct FareParts {
    double base;
    double distance_part;
    double time_part;
    double surge;
    double surge_part;
    double total;
};

/* Same checks as calculate_fare(), but fills in every part of the fare.
 * Returns FARE_OK, or an error code and leaves *out unchanged. */
int calculate_fare_parts(double distance_km, double duration_min,
                         double base_fare, double per_km, double per_min,
                         double surge, struct FareParts *out);

/* Human-readable message for an error code. */
const char *fare_error_message(int status);

#ifdef __cplusplus
}
#endif

#endif
