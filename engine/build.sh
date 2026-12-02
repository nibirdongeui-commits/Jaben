#!/bin/sh
# Builds the engine and runs the tests (Linux / macOS).
# Usage: sh engine/build.sh
set -e
cd "$(dirname "$0")"
mkdir -p bin build

gcc -std=c99 -O2 -Wall -Wextra -c src/fare.c -o build/fare.o
gcc -std=c99 -O2 -Wall -Wextra src/fare_calculator.c build/fare.o -o bin/fare_calculator -lm
g++ -std=c++17 -O2 -Wall -Wextra src/driver_matcher.cpp src/matcher.cpp -o bin/driver_matcher
g++ -std=c++17 -O2 -Wall -Wextra -Isrc tests/test_engine.cpp src/matcher.cpp build/fare.o -o build/test_engine -lm

echo "== Unit tests"
./build/test_engine

echo "== Sample runs"
./bin/fare_calculator 5 15 50 22 3.5 1.0
./bin/driver_matcher 23.7800 90.4000 tests/sample_drivers.csv
