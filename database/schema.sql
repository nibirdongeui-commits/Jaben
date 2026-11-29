CREATE DATABASE IF NOT EXISTS jaben_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jaben_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(25) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('passenger', 'driver', 'admin') NOT NULL DEFAULT 'passenger',
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE drivers (
    driver_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    license_no VARCHAR(50) NOT NULL UNIQUE,
    vehicle_model VARCHAR(80) NOT NULL,
    plate_number VARCHAR(30) NOT NULL UNIQUE,
    is_online TINYINT(1) NOT NULL DEFAULT 0,
    current_lat DECIMAL(10, 7) DEFAULT NULL,
    current_lng DECIMAL(10, 7) DEFAULT NULL,
    rating_avg DECIMAL(3, 2) NOT NULL DEFAULT 5.00,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE fare_rules (
    rule_id INT AUTO_INCREMENT PRIMARY KEY,
    base_fare DECIMAL(10, 2) NOT NULL DEFAULT 50.00,
    per_km_rate DECIMAL(10, 2) NOT NULL DEFAULT 22.00,
    per_min_rate DECIMAL(10, 2) NOT NULL DEFAULT 3.50,
    surge_multiplier DECIMAL(4, 2) NOT NULL DEFAULT 1.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE rides (
    ride_id INT AUTO_INCREMENT PRIMARY KEY,
    passenger_id INT NOT NULL,
    driver_id INT DEFAULT NULL,
    pickup_lat DECIMAL(10, 7) NOT NULL,
    pickup_lng DECIMAL(10, 7) NOT NULL,
    pickup_address VARCHAR(255) NOT NULL,
    dropoff_lat DECIMAL(10, 7) NOT NULL,
    dropoff_lng DECIMAL(10, 7) NOT NULL,
    dropoff_address VARCHAR(255) NOT NULL,
    distance_km DECIMAL(8, 2) NOT NULL,
    duration_min INT NOT NULL,
    estimated_fare DECIMAL(10, 2) NOT NULL,
    final_fare DECIMAL(10, 2) DEFAULT NULL,
    status ENUM('REQUESTED', 'MATCHED', 'DRIVER_ARRIVED', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED') NOT NULL DEFAULT 'REQUESTED',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (passenger_id) REFERENCES users(user_id),
    FOREIGN KEY (driver_id) REFERENCES drivers(driver_id)
);

CREATE TABLE ratings (
    rating_id INT AUTO_INCREMENT PRIMARY KEY,
    ride_id INT NOT NULL UNIQUE,
    reviewer_id INT NOT NULL,
    reviewee_id INT NOT NULL,
    score TINYINT NOT NULL CHECK (score BETWEEN 1 AND 5),
    comment VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ride_id) REFERENCES rides(ride_id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(user_id),
    FOREIGN KEY (reviewee_id) REFERENCES users(user_id)
);

INSERT INTO fare_rules (base_fare, per_km_rate, per_min_rate, surge_multiplier)
VALUES (50.00, 22.00, 3.50, 1.00);

-- Seed accounts (password for all accounts: password)
INSERT INTO users (full_name, email, phone, password_hash, role) VALUES
('System Admin', 'admin@jaben.com', '01700000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Arif Rahman', 'arif@jaben.com', '01700000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger'),
('Nadia Islam', 'nadia@jaben.com', '01700000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'passenger'),
('Karim Uddin', 'karim@jaben.com', '01700000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'driver'),
('Tanvir Hasan', 'tanvir@jaben.com', '01700000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'driver'),
('Sajid Mahmud', 'sajid@jaben.com', '01700000006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'driver');

INSERT INTO drivers (user_id, license_no, vehicle_model, plate_number, is_online, current_lat, current_lng, rating_avg) VALUES
(4, 'DL-2026-1001', 'Toyota Axio', 'DHK-GA-11-2345', 1, 23.7808875, 90.4071420, 4.90),
(5, 'DL-2026-1002', 'Honda Grace', 'DHK-GA-15-8890', 1, 23.7925000, 90.4078000, 4.75),
(6, 'DL-2026-1003', 'Toyota Prius', 'DHK-GA-19-4412', 0, 23.7750000, 90.3990000, 4.85);
