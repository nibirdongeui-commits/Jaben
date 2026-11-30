// driver_matcher - command-line program called by PHP (SDD section 4.2)
//
// Usage:
//   driver_matcher <pickup_lat> <pickup_lng> <drivers_csv_path>
//
// CSV format (one online driver per line, header optional):
//   driver_id,current_lat,current_lng,rating_avg
//
// Output (stdout, one line of JSON):
//   {"matched_driver_id": 1, "distance_km": 1.25, "eta_min": 4}   exit code 0
//   {"matched_driver_id": null}                                  exit code 0
//   {"error": "message"}                                         exit code 1
#include <cstdio>
#include <string>

#include "matcher.hpp"

namespace {

int print_error(const char* message) {
    std::printf("{\"error\": \"%s\"}\n", message);
    return 1;
}

bool parse_coordinate(const char* text, double& out) {
    try {
        std::size_t used = 0;
        const std::string s(text);
        out = std::stod(s, &used);
        return used == s.size();
    } catch (...) {
        return false;
    }
}

}  // namespace

int main(int argc, char* argv[]) {
    if (argc != 4) {
        return print_error("Usage: driver_matcher <pickup_lat> <pickup_lng> <drivers_csv_path>");
    }

    double lat = 0, lng = 0;
    if (!parse_coordinate(argv[1], lat) || !parse_coordinate(argv[2], lng) ||
        !jaben::valid_coordinates(lat, lng)) {
        return print_error("Pickup coordinates are invalid");
    }

    bool ok = false;
    const auto drivers = jaben::load_drivers_csv(argv[3], ok);
    if (!ok) {
        return print_error("Drivers CSV file could not be opened");
    }

    const jaben::Match m = jaben::find_best_driver(lat, lng, drivers);
    if (!m.found) {
        std::printf("{\"matched_driver_id\": null}\n");
        return 0;
    }
    std::printf("{\"matched_driver_id\": %d, \"distance_km\": %.2f, \"eta_min\": %d}\n",
                m.driver_id, m.distance_km, m.eta_min);
    return 0;
}
