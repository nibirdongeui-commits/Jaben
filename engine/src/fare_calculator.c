/*
 * fare_calculator - command-line program called by PHP (FR-FARE-01 to FR-FARE-05)
 *
 * Usage:
 *   fare_calculator <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>
 *
 * Output (stdout, one line of JSON), see docs/design/engine-design.md section 4.1:
 *   {"estimated_fare": 212.50, "base": 50.00, "distance_part": 110.00,
 *    "time_part": 52.50, "surge": 1.00, "surge_part": 0.00}   exit code 0
 *   {"error": "message"}                exit code 1
 */
#include <errno.h>
#include <stdio.h>
#include <stdlib.h>
#include "fare.h"

/* Converts a whole argument to a double. Rejects "12abc", "" and overflow. */
static int parse_number(const char *text, double *out)
{
    char *end = NULL;
    errno = 0;
    *out = strtod(text, &end);
    return end != text && *end == '\0' && errno == 0;
}

static int print_error(const char *message)
{
    printf("{\"error\": \"%s\"}\n", message);
    return 1;
}

int main(int argc, char *argv[])
{
    double values[6];
    struct FareParts parts;
    int i;
    int status;

    if (argc != 7) {
        return print_error("Usage: fare_calculator <distance_km> <duration_min> <base_fare> <per_km> <per_min> <surge>");
    }

    for (i = 0; i < 6; i++) {
        if (!parse_number(argv[i + 1], &values[i])) {
            return print_error(fare_error_message(FARE_ERR_NOT_A_NUMBER));
        }
    }

    status = calculate_fare_parts(values[0], values[1], values[2], values[3], values[4], values[5], &parts);
    if (status != FARE_OK) {
        return print_error(fare_error_message(status));
    }

    printf("{\"estimated_fare\": %.2f, \"base\": %.2f, \"distance_part\": %.2f, "
           "\"time_part\": %.2f, \"surge\": %.2f, \"surge_part\": %.2f}\n",
           parts.total, parts.base, parts.distance_part,
           parts.time_part, parts.surge, parts.surge_part);
    return 0;
}
