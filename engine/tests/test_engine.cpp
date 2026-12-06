// test_engine.cpp - unit tests for the fare calculator (C) and driver matcher (C++).
//
// Test cases are chosen with equivalence partitioning and boundary value
// analysis (Software Engineering, Ch 8). IDs match docs/ENGINE_TEST_REPORT.md.
//
// Build and run with engine/build.bat (Windows) or engine/build.sh (Linux/macOS).
#include <chrono>
#include <cmath>
#include <cstdio>
#include <string>
#include <vector>

#include "fare.h"
#include "matcher.hpp"

static int passed = 0;
static int failed = 0;

static void check(bool condition, const char* id, const char* description) {
    if (condition) {
        ++passed;
        std::printf("  PASS  %-4s %s\n", id, description);
    } else {
        ++failed;
        std::printf("  FAIL  %-4s %s\n", id, description);
    }
}

static bool near(double a, double b, double tolerance = 0.005) {
    return std::fabs(a - b) <= tolerance;
}

// Default rates from database/schema.sql (fare_rules)
static const double BASE = 50.00, PER_KM = 22.00, PER_MIN = 3.50;

static void test_fare() {
    std::printf("Fare calculator (FR-FARE, FR-SURGE)\n");
    double fare = -1;

    check(calculate_fare(5, 15, BASE, PER_KM, PER_MIN, 1.0, &fare) == FARE_OK && near(fare, 212.50),
          "F1", "normal trip: 5 km, 15 min, no surge = 212.50");
    check(calculate_fare(0, 0, BASE, PER_KM, PER_MIN, 1.0, &fare) == FARE_OK && near(fare, 50.00),
          "F2", "boundary: 0 km, 0 min = base fare 50.00");
    check(calculate_fare(5, 15, BASE, PER_KM, PER_MIN, 1.5, &fare) == FARE_OK && near(fare, 318.75),
          "F3", "surge 1.5x: 212.50 x 1.5 = 318.75");
    check(calculate_fare(5, 15, BASE, PER_KM, PER_MIN, 5.0, &fare) == FARE_OK && near(fare, 1062.50),
          "F4", "boundary: surge 5.0 (maximum) is accepted");
    check(calculate_fare(5, 15, BASE, PER_KM, PER_MIN, 0.99, &fare) == FARE_ERR_SURGE_RANGE,
          "F5", "boundary: surge 0.99 (below 1.0) is rejected");
    check(calculate_fare(5, 15, BASE, PER_KM, PER_MIN, 5.01, &fare) == FARE_ERR_SURGE_RANGE,
          "F6", "boundary: surge 5.01 (above 5.0) is rejected");
    check(calculate_fare(-1, 15, BASE, PER_KM, PER_MIN, 1.0, &fare) == FARE_ERR_NEGATIVE,
          "F7", "invalid: negative distance is rejected");
    check(calculate_fare(5, -1, BASE, PER_KM, PER_MIN, 1.0, &fare) == FARE_ERR_NEGATIVE,
          "F8", "invalid: negative duration is rejected");
    check(calculate_fare(NAN, 15, BASE, PER_KM, PER_MIN, 1.0, &fare) == FARE_ERR_NOT_A_NUMBER,
          "F9", "invalid: not-a-number input is rejected");
    check(calculate_fare(1.234, 0, 0, 1, 0, 1.0, &fare) == FARE_OK && near(fare, 1.23, 0.0001),
          "F10", "result is rounded to 2 decimal places");

    FareParts p{};
    check(calculate_fare_parts(5, 15, BASE, PER_KM, PER_MIN, 1.5, &p) == FARE_OK &&
              near(p.base, 50.00) && near(p.distance_part, 110.00) && near(p.time_part, 52.50) &&
              near(p.surge_part, 106.25) && near(p.total, 318.75),
          "F11", "breakdown (FR-FARE-05): 50.00 + 110.00 + 52.50 + surge 106.25 = 318.75");

    bool all_add_up = true;
    const double distances[] = {0, 0.37, 3.6, 12.345, 40};
    const double surges[] = {1.0, 1.25, 1.7, 3.33, 5.0};
    for (double km : distances) {
        for (double s : surges) {
            calculate_fare_parts(km, km * 3, BASE, PER_KM, PER_MIN, s, &p);
            if (!near(p.base + p.distance_part + p.time_part + p.surge_part, p.total, 0.0001)) {
                all_add_up = false;
            }
        }
    }
    check(all_add_up, "F12", "parts always add up to the total (25 input combinations)");

    // Without surge the surge part must be exactly 0.00, never -0.00 (rounding bug found in review).
    bool never_negative_zero = true;
    for (int i = 1; i <= 2000; ++i) {
        const double km = i * 0.01;
        calculate_fare_parts(km, std::ceil(km / 20.0 * 60.0), BASE, PER_KM, PER_MIN, 1.0, &p);
        if (std::signbit(p.surge_part) || p.surge_part != 0.0) {
            never_negative_zero = false;
        }
    }
    check(never_negative_zero, "F13", "no surge -> surge part is 0.00, never -0.00 (0.01 to 20 km)");
}

static void test_matcher() {
    using namespace jaben;
    std::printf("Driver matcher (FR-MATCH)\n");

    const double LAT = 23.7800, LNG = 90.4000;           // pickup in Dhaka
    const double KM_PER_DEG_LAT = 111.195;               // 1 degree of latitude
    auto north = [&](double km) { return LAT + km / KM_PER_DEG_LAT; };

    check(near(haversine_km(LAT, LNG, LAT, LNG), 0.0), "M1", "same point is 0 km away");
    check(near(haversine_km(LAT, LNG, north(1.0), LNG), 1.0, 0.01), "M2", "Haversine: 1 km north is 1 km");

    check(!find_best_driver(LAT, LNG, {}).found, "M3", "no online drivers -> no match");
    check(!find_best_driver(LAT, LNG, {{1, north(6), LNG, 5.0}}).found,
          "M4", "only driver is 6 km away (outside 5 km) -> no match");

    const double d = haversine_km(LAT, LNG, north(3), LNG);
    check(find_best_driver(LAT, LNG, {{1, north(3), LNG, 5.0}}, d).found,
          "M5", "boundary: driver exactly on the radius is included");
    check(!find_best_driver(LAT, LNG, {{1, north(3), LNG, 5.0}}, d - 0.001).found,
          "M6", "boundary: driver just outside the radius is excluded");

    Match m = find_best_driver(LAT, LNG, {{1, north(2), LNG, 4.5}, {2, north(1), LNG, 4.5}});
    check(m.found && m.driver_id == 2, "M7", "same rating -> nearest driver wins");

    m = find_best_driver(LAT, LNG, {{1, north(1.00), LNG, 4.0}, {2, north(1.05), LNG, 5.0}});
    check(m.found && m.driver_id == 2, "M8", "close call -> better-rated driver wins (1.05 km, 5.0 beats 1.0 km, 4.0)");

    m = find_best_driver(LAT, LNG, {{1, north(1), LNG, 3.0}, {2, north(3), LNG, 5.0}});
    check(m.found && m.driver_id == 1, "M9", "distance matters most (1 km, 3.0 beats 3 km, 5.0)");

    m = find_best_driver(LAT, LNG, {{7, north(1), LNG, 5.0}, {3, north(1), LNG, 5.0}});
    check(m.found && m.driver_id == 3, "M10", "exact tie -> lower driver id (same answer every time)");

    m = find_best_driver(LAT, LNG, {{1, 999, LNG, 5.0}, {2, north(2), LNG, 5.0}});
    check(m.found && m.driver_id == 2, "M11", "driver with impossible coordinates is skipped");

    check(eta_minutes(0) == 1 && eta_minutes(1.25) == 4 && eta_minutes(5) == 15,
          "M12", "ETA at 20 km/h: 0 km -> 1 min, 1.25 km -> 4 min, 5 km -> 15 min");

    Driver parsed{};
    check(!parse_driver_line("driver_id,current_lat,current_lng,rating_avg", parsed),
          "M13", "CSV header line is skipped");
    check(parse_driver_line("1, 23.7808875, 90.4071420, 4.90", parsed) && parsed.id == 1 && near(parsed.rating, 4.90),
          "M14", "valid CSV line is read");
    check(!parse_driver_line("1,23.78,abc,4.9", parsed) && !parse_driver_line("1.5,23.78,90.40,4.9", parsed) &&
          !parse_driver_line("1,23.78,90.40", parsed),
          "M15", "malformed CSV lines are rejected");

    bool ok = true;
    load_drivers_csv("this_file_does_not_exist.csv", ok);
    check(!ok, "M16", "missing CSV file is reported as an error");

    check(near(match_score(1.0, 0.0), 1.4) && near(match_score(1.0, 6.0), 1.0),
          "M17", "rating is clamped to 1..5 (FR-MATCH-04): 0 counts as 1, 6 counts as 5");

    std::vector<Driver> many;
    for (int i = 1; i <= 1000; ++i) {
        many.push_back({i, LAT + (i % 100) * 0.0004, LNG + (i / 100) * 0.0004, 3.0 + (i % 20) / 10.0});
    }
    const auto start = std::chrono::steady_clock::now();
    m = find_best_driver(LAT, LNG, many);
    const double ms = std::chrono::duration<double, std::milli>(std::chrono::steady_clock::now() - start).count();
    std::printf("        (1,000 drivers matched in %.3f ms)\n", ms);
    check(m.found && ms < 500.0, "M18", "1,000 online drivers matched in under 500 ms (NFR-PERF-02)");
}

int main() {
    test_fare();
    test_matcher();
    std::printf("\n%d passed, %d failed\n", passed, failed);
    return failed == 0 ? 0 : 1;
}
