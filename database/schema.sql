CREATE DATABASE IF NOT EXISTS aeroops CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aeroops;

CREATE TABLE stations (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(8) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  timezone VARCHAR(64) NOT NULL DEFAULT 'Europe/Istanbul',
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE staff (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  station_id BIGINT UNSIGNED NOT NULL,
  employee_code VARCHAR(32) NOT NULL,
  full_name VARCHAR(160) NOT NULL,
  role VARCHAR(80) NOT NULL,
  phone VARCHAR(40) NULL,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_staff_station_code (station_id, employee_code),
  CONSTRAINT fk_staff_station FOREIGN KEY (station_id) REFERENCES stations(id)
) ENGINE=InnoDB;

CREATE TABLE vehicles (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  station_id BIGINT UNSIGNED NOT NULL,
  fleet_number VARCHAR(32) NOT NULL,
  vehicle_type VARCHAR(80) NOT NULL,
  status ENUM('available','assigned','maintenance','out_of_service') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_vehicle_station_fleet (station_id, fleet_number),
  CONSTRAINT fk_vehicle_station FOREIGN KEY (station_id) REFERENCES stations(id)
) ENGINE=InnoDB;

CREATE TABLE flights (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  station_id BIGINT UNSIGNED NOT NULL,
  flight_number VARCHAR(16) NOT NULL,
  movement_type ENUM('arrival','departure') NOT NULL,
  origin_destination VARCHAR(8) NOT NULL,
  scheduled_time DATETIME NOT NULL,
  estimated_time DATETIME NULL,
  actual_time DATETIME NULL,
  status ENUM('scheduled','estimated','on_block','boarding','departed','arrived','cancelled','completed') NOT NULL DEFAULT 'scheduled',
  registration VARCHAR(16) NULL,
  aircraft_type VARCHAR(16) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_flights_station_time (station_id, scheduled_time),
  KEY idx_flights_number (flight_number),
  CONSTRAINT fk_flights_station FOREIGN KEY (station_id) REFERENCES stations(id)
) ENGINE=InnoDB;

CREATE TABLE ground_tasks (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  station_id BIGINT UNSIGNED NOT NULL,
  flight_id BIGINT UNSIGNED NULL,
  assigned_staff_id BIGINT UNSIGNED NULL,
  assigned_vehicle_id BIGINT UNSIGNED NULL,
  task_type VARCHAR(80) NOT NULL,
  title VARCHAR(160) NOT NULL,
  description TEXT NULL,
  planned_start DATETIME NULL,
  planned_end DATETIME NULL,
  actual_start DATETIME NULL,
  actual_end DATETIME NULL,
  status ENUM('pending','in_progress','completed','cancelled','blocked') NOT NULL DEFAULT 'pending',
  priority ENUM('low','normal','high','critical') NOT NULL DEFAULT 'normal',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_tasks_station_status (station_id, status),
  CONSTRAINT fk_tasks_station FOREIGN KEY (station_id) REFERENCES stations(id),
  CONSTRAINT fk_tasks_flight FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE SET NULL,
  CONSTRAINT fk_tasks_staff FOREIGN KEY (assigned_staff_id) REFERENCES staff(id) ON DELETE SET NULL,
  CONSTRAINT fk_tasks_vehicle FOREIGN KEY (assigned_vehicle_id) REFERENCES vehicles(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  station_id BIGINT UNSIGNED NULL,
  actor_user_id BIGINT UNSIGNED NULL,
  action VARCHAR(80) NOT NULL,
  entity_type VARCHAR(80) NOT NULL,
  entity_id BIGINT UNSIGNED NULL,
  details_json JSON NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_audit_station_created (station_id, created_at)
) ENGINE=InnoDB;

-- Synthetic demo station only. No real operational records are included.
INSERT INTO stations (code, name, timezone) VALUES ('DEMO', 'Demo Station', 'Europe/Istanbul');
