-- ============================================
-- Water Billing Management System
-- Database Schema for water_db (MySQL/MariaDB)
-- ============================================

CREATE DATABASE IF NOT EXISTS water_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE water_db;

-- --------------------------------------------
-- Users (System Operators)
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Customers
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS customers (
    cust_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Meters
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS meters (
    meter_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cust_id BIGINT UNSIGNED NOT NULL,
    reading DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_meters_customer
        FOREIGN KEY (cust_id) REFERENCES customers (cust_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Bills
-- --------------------------------------------
CREATE TABLE IF NOT EXISTS bills (
    bill_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cust_id BIGINT UNSIGNED NOT NULL,
    meter_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    date DATE NOT NULL,
    previous_reading DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    current_reading DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    rate_per_unit DECIMAL(8, 2) NOT NULL DEFAULT 500.00,
    status ENUM('pending', 'paid', 'overdue') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_bills_customer
        FOREIGN KEY (cust_id) REFERENCES customers (cust_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bills_meter
        FOREIGN KEY (meter_id) REFERENCES meters (meter_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------
-- Indexes
-- --------------------------------------------
CREATE INDEX idx_meters_cust_id ON meters (cust_id);
CREATE INDEX idx_bills_cust_id ON bills (cust_id);
CREATE INDEX idx_bills_meter_id ON bills (meter_id);
CREATE INDEX idx_bills_date ON bills (date);
CREATE INDEX idx_bills_status ON bills (status);

-- --------------------------------------------
-- Sample Data (optional)
-- --------------------------------------------
-- Admin user (password: password)
INSERT INTO users (name, username, email, password) VALUES
('Admin Operator', 'admin', 'admin@waterbilling.rw', '$2y$12$LJ3m4ys3Lk2w5n6Y7k8L9u0a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q');

-- Customers
INSERT INTO customers (name, address) VALUES
('Jean Pierre Habimana', 'KN 14 Ave, Kacyiru, Kigali'),
('Alice Mukamana',       'KG 25 St, Kimihurura, Kigali'),
('Patrick Niyonzima',    'KK 45 Rd, Kicukiro, Kigali'),
('Grace Uwimana',        'KN 78 Blvd, Nyarutarama, Kigali');

-- Meters
INSERT INTO meters (cust_id, reading) VALUES
(1, 1250.50),
(2, 850.75),
(3, 2100.00),
(4, 560.25);

-- Bills (sample)
INSERT INTO bills (cust_id, meter_id, amount, date, previous_reading, current_reading, rate_per_unit, status) VALUES
(1, 1, 250000.00, '2024-01-01', 0, 500.00, 500.00, 'paid'),
(1, 1, 375250.00, '2024-02-01', 500.00, 1250.50, 500.00, 'pending'),
(2, 2, 425375.00, '2024-01-01', 0, 850.75, 500.00, 'paid');
