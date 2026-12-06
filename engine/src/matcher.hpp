// matcher.hpp - Driver matching logic for Jaben (FR-MATCH-01 to FR-MATCH-08)
//
// Rule: among online drivers within 5 km of the pickup point, choose the one
// with the lowest score, where
//     score = distance_km * (1 + (5 - rating) / 10)
// A 5.0-rated driver keeps their real distance; a 4.0-rated driver counts as
// 10% further away. So distance matters most, and rating breaks close calls.
#ifndef JABEN_MATCHER_HPP
#define JABEN_MATCHER_HPP

#include <string>
#include <vector>

namespace jaben {

constexpr double MAX_RADIUS_KM = 5.0;
constexpr double AVG_CITY_SPEED_KMH = 20.0;
constexpr double RADIUS_TOLERANCE_KM = 0.000001;  // 1 mm, for rounding only (FR-MATCH-03)

struct Driver {
    int id;
    double lat;
    double lng;
    double rating;
};

struct Match {
    bool found;
    int driver_id;
    double distance_km;
    int eta_min;
};

// Great-circle distance between two GPS points, in km.
double haversine_km(double lat1, double lng1, double lat2, double lng2);

// Lower is better. Rating is clamped to the range 1..5 (FR-MATCH-04).
double match_score(double distance_km, double rating);

// Minutes to reach the pickup at average city speed (at least 1).
int eta_minutes(double distance_km);

bool valid_coordinates(double lat, double lng);

// Picks the best driver, or returns found = false if none is within the radius.
Match find_best_driver(double pickup_lat, double pickup_lng,
                       const std::vector<Driver>& drivers,
                       double radius_km = MAX_RADIUS_KM);

// Parses one CSV line "driver_id,current_lat,current_lng,rating_avg".
// Returns false for headers, blank lines and malformed rows.
bool parse_driver_line(const std::string& line, Driver& out);

// Reads all valid drivers from a CSV file. Sets ok = false if the file
// cannot be opened.
std::vector<Driver> load_drivers_csv(const std::string& path, bool& ok);

}  // namespace jaben

#endif
