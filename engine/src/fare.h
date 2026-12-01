/*
 * fare.h - Fare calculation logic for Jaben? (FR-13)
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

/* Human-readable message for an error code. */
const char *fare_error_message(int status);

#ifdef __cplusplus
}
#endif

#endif
