CREATE DATABASE  IF NOT EXISTS iot_platform;

USE iot_platform;

-- create tables ...

-- ============================================================
-- 1. LOCATIONS (inserted by SQL script, used for dropdown)
-- ============================================================
CREATE TABLE IF NOT EXISTS locations (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ;

-- Sample locations (mandatory from Brief 1)
INSERT INTO locations (name, description) VALUES
('Building 1 - Floor 2', 'Main office sensors area'),
('Warehouse East', 'Storage and logistics zone'),
('Central Hub', 'Core network equipment room'),
('Rooftop Lab', 'Outdoor environmental sensors'),
('Pump Station 3', 'Industrial pump monitoring'),
('Server Room B', 'Data center environmental monitoring');

-- ============================================================
-- 2. GROUPS (optional CRUD, used to organize devices)
-- ============================================================
CREATE TABLE IF NOT EXISTS `groups` (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO `groups` (name, description) VALUES
('Climate Sensors', 'Temperature and humidity devices'),
('Energy Monitors', 'Power and smart meters'),
('Air Quality', 'Gas and particulate sensors'),
('Industrial', 'Heavy-duty equipment');

-- ============================================================
-- 3. DEVICES (mandatory full CRUD)
-- ============================================================
CREATE TABLE IF NOT EXISTS C (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    serial_number VARCHAR(100) NOT NULL UNIQUE,
    status      ENUM('Online', 'Offline', 'Under maintenance') NOT NULL DEFAULT 'Offline',
    location_id INT NOT NULL,
    group_id    INT DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_devices_location
        FOREIGN KEY (location_id) REFERENCES locations(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_devices_group
        FOREIGN KEY (group_id) REFERENCES `groups`(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ;

-- Sample devices (matching the UI demo)
INSERT INTO devices (name, serial_number, status, location_id, group_id) VALUES
('Temperature Sensor A1', 'TS-2024-001', 'Online', 1, 1),
('Humidity Node B3', 'HN-2024-078', 'Offline', 2, 1),
('Smart Meter X200', 'SM-2024-112', 'Under maintenance', 3, 2),
('Air Quality Monitor', 'AQ-2024-005', 'Online', 4, 3),
('Pressure Transducer P9', 'PT-2024-209', 'Offline', 5, 4);

-- ============================================================
-- 4. SENSORS (each device can have multiple sensors)
-- ============================================================
CREATE TABLE IF NOT EXISTS sensors (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    device_id   INT NOT NULL,
    name        VARCHAR(100) NOT NULL,
    type        VARCHAR(50) NOT NULL,          -- e.g. temperature, humidity, pressure
    unit        VARCHAR(20) DEFAULT NULL,       -- e.g. °C, %, hPa
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_sensors_device
        FOREIGN KEY (device_id) REFERENCES devices(id)
        ON DELETE CASCADE          -- Brief 1 rule: removing a device removes its sensors
        ON UPDATE CASCADE
);

-- Sample sensors
INSERT INTO sensors (device_id, name, type, unit) VALUES
(1, 'Temp Probe 1', 'temperature', '°C'),
(1, 'Temp Probe 2', 'temperature', '°C'),
(2, 'Humidity Sensor', 'humidity', '%'),
(3, 'Voltage Sensor', 'voltage', 'V'),
(3, 'Current Sensor', 'current', 'A'),
(4, 'CO2 Sensor', 'co2', 'ppm'),
(4, 'PM2.5 Sensor', 'particulate', 'µg/m³'),
(5, 'Pressure Sensor', 'pressure', 'bar');

-- ============================================================
-- 5. MEASUREMENTS (time-series data sent by sensors)
-- ============================================================
CREATE TABLE IF NOT EXISTS measurements (
    id          BIGINT AUTO_INCREMENT PRIMARY KEY,
    sensor_id   INT NOT NULL,
    value       DECIMAL(12,4) NOT NULL,
    measured_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_measurements_sensor
        FOREIGN KEY (sensor_id) REFERENCES sensors(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Sample measurements (a few readings)
INSERT INTO measurements (sensor_id, value, measured_at) VALUES
(1, 22.5000, '2026-12-20 08:00:00'),
(1, 23.1000, '2026-12-20 09:00:00'),
(2, 22.8000, '2026-12-20 08:00:00'),
(3, 45.2000, '2026-12-20 08:00:00'),
(4, 230.1000, '2026-12-20 08:00:00'),
(5, 12.5000, '2026-12-20 08:00:00'),
(6, 412.0000, '2026-12-20 08:00:00'),
(7, 18.3000, '2026-12-20 08:00:00'),
(8, 1.2000, '2026-12-20 08:00:00');

-- ============================================================
-- 6. USERS (optional: simple administrator login)
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(50) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,          -- store hashed password (password_hash)
    role        ENUM('admin', 'operator') NOT NULL DEFAULT 'admin',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin user: username = admin, password = admin123
-- (password_hash('admin123', PASSWORD_DEFAULT) precomputed)
-- INSERT INTO users (username, password, role) VALUES
-- ('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeF6l2r5cJ8Xg8lK5J5Y5Z5Z5Z5Z5Z5Z5e', 'admin');
-- -- ⚠️ Replace the hash above with a freshly generated one using password_hash()
-- -- Example PHP snippet: echo password_hash('admin123', PASSWORD_DEFAULT);

-- -- ============================================================
-- -- 7. INDEXES for performance on filters and joins
-- -- ============================================================
-- CREATE INDEX idx_devices_status ON devices(status);
-- CREATE INDEX idx_devices_name ON devices(name);
-- CREATE INDEX idx_devices_location ON devices(location_id);
-- CREATE INDEX idx_sensors_device ON sensors(device_id);
-- CREATE INDEX idx_measurements_sensor ON measurements(sensor_id);
-- CREATE INDEX idx_measurements_measured_at ON measurements(measured_at);

-- -- ============================================================
-- -- 8. USEFUL VIEWS (optional for dashboard stats)
-- -- ============================================================
-- CREATE OR REPLACE VIEW v_device_stats AS
-- SELECT
--     COUNT(*) AS total_devices,
--     SUM(status = 'Online') AS online_count,
--     SUM(status = 'Offline') AS offline_count,
--     SUM(status = 'Under maintenance') AS maintenance_count
-- FROM devices;

-- -- ============================================================
-- -- 9. DEMONSTRATION QUERIES (for reference / testing)
-- -- ============================================================
-- -- Dashboard counts:
-- -- SELECT * FROM v_device_stats;
-- --
-- -- Device list with location and group:
-- -- SELECT d.id, d.name, d.serial_number, d.status,
-- --        l.name AS location_name, g.name AS group_name
-- -- FROM devices d
-- -- JOIN locations l ON d.location_id = l.id
-- -- LEFT JOIN `groups` g ON d.group_id = g.id
-- -- ORDER BY d.name;
-- --
-- -- Filter by status:
-- -- SELECT * FROM devices WHERE status = 'Online';
-- --
-- -- Search by name:
-- -- SELECT * FROM devices WHERE name LIKE '%Sensor%';