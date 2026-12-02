@echo off
REM Builds the engine and runs the tests on Windows (needs MinGW-w64 gcc/g++ in PATH).
REM Usage: double-click, or run  engine\build.bat  from the project folder.
REM -static makes the .exe files run on any Windows PC without extra DLLs (XAMPP).
setlocal
cd /d "%~dp0"
if not exist bin mkdir bin
if not exist build mkdir build

gcc -std=c99 -O2 -Wall -Wextra -c src\fare.c -o build\fare.o || goto :fail
gcc -std=c99 -O2 -Wall -Wextra -static src\fare_calculator.c build\fare.o -o bin\fare_calculator.exe || goto :fail
g++ -std=c++17 -O2 -Wall -Wextra -static src\driver_matcher.cpp src\matcher.cpp -o bin\driver_matcher.exe || goto :fail
g++ -std=c++17 -O2 -Wall -Wextra -static -Isrc tests\test_engine.cpp src\matcher.cpp build\fare.o -o build\test_engine.exe || goto :fail

echo == Unit tests
build\test_engine.exe || goto :fail

echo == Sample runs
bin\fare_calculator.exe 5 15 50 22 3.5 1.0
bin\driver_matcher.exe 23.7800 90.4000 tests\sample_drivers.csv
echo.
echo Build OK
pause
exit /b 0

:fail
echo.
echo Build or tests FAILED
pause
exit /b 1
