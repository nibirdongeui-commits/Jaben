// matcher.cpp - Driver matching logic for Jaben (FR-MATCH-01 to FR-MATCH-08)
#include "matcher.hpp"

#include <algorithm>
#include <cmath>
#include <fstream>
#include <sstream>

namespace jaben {

namespace {

constexpr double EARTH_RADIUS_KM = 6371.0;
constexpr double PI = 3.14159265358979323846;

double to_radians(double degrees) { return degrees * PI / 180.0; }

// Converts the whole field to a number; rejects "", "abc" and "1.2x".
bool parse_number(const std::string& text, double& out) {
    if (text.empty()) return false;
    std::size_t used = 0;
    try {
        out = std::stod(text, &used);
    } catch (...) {
        return false;
    }
    return used == text.size() && std::isfinite(out);
}

std::string trim(const std::string& s) {
    const char* spaces = " \t\r\n";
    const auto start = s.find_first_not_of(spaces);
    if (start == std::string::npos) return "";
    const auto end = s.find_last_not_of(spaces);
    return s.substr(start, end - start + 1);
}

}  // namespace

double haversine_km(double lat1, double lng1, double lat2, double lng2) {
    const double d_lat = to_radians(lat2 - lat1);
    const double d_lng = to_radians(lng2 - lng1);
    const double a = std::sin(d_lat / 2) * std::sin(d_lat / 2) +
                     std::cos(to_radians(lat1)) * std::cos(to_radians(lat2)) *
                         std::sin(d_lng / 2) * std::sin(d_lng / 2);
    return 2 * EARTH_RADIUS_KM * std::asin(std::min(1.0, std::sqrt(a)));
}

double match_score(double distance_km, double rating) {
    const double r = std::max(1.0, std::min(5.0, rating));  // FR-MATCH-04: ratings count as 1 to 5
    return distance_km * (1.0 + (5.0 - r) / 10.0);
}

int eta_minutes(double distance_km) {
    const int minutes = static_cast<int>(std::ceil(distance_km / AVG_CITY_SPEED_KMH * 60.0));
    return std::max(1, minutes);
}

bool valid_coordinates(double lat, double lng) {
    return std::isfinite(lat) && std::isfinite(lng) &&
           lat >= -90.0 && lat <= 90.0 && lng >= -180.0 && lng <= 180.0;
}

Match find_best_driver(double pickup_lat, double pickup_lng,
                       const std::vector<Driver>& drivers, double radius_km) {
    Match best{false, 0, 0.0, 0};
    double best_score = 0.0;

    for (const Driver& d : drivers) {
        if (!valid_coordinates(d.lat, d.lng)) continue;

        const double distance = haversine_km(pickup_lat, pickup_lng, d.lat, d.lng);
        // FR-MATCH-03: a driver exactly on the radius is included. Two floating-point
        // results of the same distance can differ in the last bit between compilers
        // (found on a Windows MinGW build), so allow 1 mm of rounding.
        if (distance > radius_km + RADIUS_TOLERANCE_KM) continue;

        const double score = match_score(distance, d.rating);
        // Ties: closer driver first, then lower id, so the result is always the same.
        const bool better = !best.found || score < best_score ||
                            (score == best_score && (distance < best.distance_km ||
                             (distance == best.distance_km && d.id < best.driver_id)));
        if (better) {
            best = Match{true, d.id, distance, eta_minutes(distance)};
            best_score = score;
        }
    }
    return best;
}

bool parse_driver_line(const std::string& line, Driver& out) {
    std::stringstream ss(line);
    std::string field;
    std::vector<std::string> fields;
    while (std::getline(ss, field, ',')) fields.push_back(trim(field));
    if (fields.size() != 4) return false;

    double id = 0, lat = 0, lng = 0, rating = 0;
    if (!parse_number(fields[0], id) || !parse_number(fields[1], lat) ||
        !parse_number(fields[2], lng) || !parse_number(fields[3], rating)) {
        return false;  // header row or malformed data
    }
    if (id < 1 || id != std::floor(id) || !valid_coordinates(lat, lng)) return false;

    out = Driver{static_cast<int>(id), lat, lng, rating};
    return true;
}

std::vector<Driver> load_drivers_csv(const std::string& path, bool& ok) {
    std::vector<Driver> drivers;
    std::ifstream file(path);
    ok = file.is_open();
    if (!ok) return drivers;

    std::string line;
    while (std::getline(file, line)) {
        Driver d{};
        if (parse_driver_line(line, d)) drivers.push_back(d);
    }
    return drivers;
}

}  // namespace jaben
