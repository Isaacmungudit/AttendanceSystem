-- =====================================================
-- Attendance Management System - Normalized Schema (v2)
-- Import in phpMyAdmin or:  mysql -u root -p < schema.sql
-- =====================================================

DROP DATABASE IF EXISTS attendance_system;
CREATE DATABASE attendance_system CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE attendance_system;

-- ---------------------------------------------------
-- ROLES: lookup table instead of a hardcoded ENUM on users.
-- Keeps "who can do what" data-driven and separate from user identity.
-- ---------------------------------------------------
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(30) NOT NULL UNIQUE   -- admin | supervisor | employee
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- DEPARTMENTS: lookup table instead of a free-text column on users.
-- Supervisors are meaningfully tied to the department/field they monitor.
-- ---------------------------------------------------
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- EMPLOYEE_IDENTIFIERS: pre-issued unique staff IDs.
-- An admin creates a row here BEFORE the person exists as a system user.
-- Self-registration checks this table first — no matching, unused ID
-- means no account, which is what keeps outsiders out.
-- ---------------------------------------------------
CREATE TABLE employee_identifiers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id VARCHAR(30) NOT NULL UNIQUE,
    intended_name VARCHAR(100) DEFAULT NULL,     -- optional, for admin's own reference
    department_id INT DEFAULT NULL,
    is_used TINYINT(1) NOT NULL DEFAULT 0,
    issued_by INT DEFAULT NULL,                  -- admin who issued it
    issued_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    used_by INT DEFAULT NULL,                     -- filled in once claimed
    used_at DATETIME DEFAULT NULL,

    CONSTRAINT fk_ident_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- USERS: core identity/login table only. Role, department, and (for
-- employees) the identifier used to register all live in their own
-- tables and are referenced here by foreign key.
-- ---------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_identifier_id INT DEFAULT NULL UNIQUE,  -- NULL for admin/supervisor accounts created directly
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    department_id INT DEFAULT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user_identifier FOREIGN KEY (employee_identifier_id) REFERENCES employee_identifiers(id) ON DELETE SET NULL,
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES roles(id),
    CONSTRAINT fk_user_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE employee_identifiers
    ADD CONSTRAINT fk_ident_issued_by FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL,
    ADD CONSTRAINT fk_ident_used_by FOREIGN KEY (used_by) REFERENCES users(id) ON DELETE SET NULL;

-- ---------------------------------------------------
-- WORK_SITES: registered premises with GPS + geofence radius.
-- ---------------------------------------------------
CREATE TABLE work_sites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    radius_meters INT NOT NULL DEFAULT 150,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- ATTENDANCE: one row per work session (the "shift"). Holds status only —
-- no GPS/time columns here, those belong to attendance_events below.
-- ---------------------------------------------------
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    site_id INT DEFAULT NULL,
    status ENUM('active','completed','force_closed') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_attendance_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_attendance_site FOREIGN KEY (site_id) REFERENCES work_sites(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- ATTENDANCE_EVENTS: the actual GPS-stamped check-in / check-out moments.
-- Separated out so GPS data has one clear home and the model can grow
-- (e.g. breaks) without reshaping the attendance table.
-- Visible only to admin/supervisor — enforced in PHP, not in the schema.
-- ---------------------------------------------------
CREATE TABLE attendance_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attendance_id INT NOT NULL,
    event_type ENUM('check_in','check_out') NOT NULL,
    event_time DATETIME NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    within_geofence TINYINT(1) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_event_attendance FOREIGN KEY (attendance_id) REFERENCES attendance(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- FORCED_LOGOUTS: kept separate from attendance so the "why/who/when" of
-- a supervisor override has its own auditable record instead of being
-- three extra nullable columns on every attendance row.
-- ---------------------------------------------------
CREATE TABLE forced_logouts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attendance_id INT NOT NULL UNIQUE,
    supervisor_id INT NOT NULL,
    reason TEXT NOT NULL,
    forced_at DATETIME NOT NULL,

    CONSTRAINT fk_forced_attendance FOREIGN KEY (attendance_id) REFERENCES attendance(id) ON DELETE CASCADE,
    CONSTRAINT fk_forced_supervisor FOREIGN KEY (supervisor_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- VISITORS: identity of an external guest, kept separate from their
-- individual visits (a repeat visitor shouldn't create duplicate people).
-- ---------------------------------------------------
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    id_number VARCHAR(50) DEFAULT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- VISITOR_VISITS: one row per visit. Registered by an admin (or
-- front-desk staff using the admin account) replacing the paper book.
-- ---------------------------------------------------
CREATE TABLE visitor_visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id INT NOT NULL,
    host_employee_id INT DEFAULT NULL,     -- who they're at the company to see
    registered_by INT NOT NULL,            -- admin who logged the visit
    purpose_of_visit VARCHAR(255) DEFAULT NULL,
    check_in_time DATETIME NOT NULL,
    check_out_time DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_visit_visitor FOREIGN KEY (visitor_id) REFERENCES visitors(id) ON DELETE CASCADE,
    CONSTRAINT fk_visit_host FOREIGN KEY (host_employee_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_visit_registrar FOREIGN KEY (registered_by) REFERENCES users(id)
) ENGINE=InnoDB;

-- =====================================================
-- SEED DATA
-- =====================================================
INSERT INTO roles (role_name) VALUES ('admin'), ('supervisor'), ('employee');

INSERT INTO departments (department_name) VALUES ('Administration'), ('Operations'), ('Sales'), ('Front Desk');

-- Default password for all seeded accounts: password123 (bcrypt hash below)
INSERT INTO users (full_name, email, password, role_id, department_id) VALUES
('System Admin', 'admin@company.com', '$2b$10$wK.E3.FveVjJyk3p5BtV3ekw0h826UvWd.wTMFYChaMZGP7o/nkje', (SELECT id FROM roles WHERE role_name='admin'), (SELECT id FROM departments WHERE department_name='Administration')),
('Jane Supervisor', 'supervisor@company.com', '$2b$10$wK.E3.FveVjJyk3p5BtV3ekw0h826UvWd.wTMFYChaMZGP7o/nkje', (SELECT id FROM roles WHERE role_name='supervisor'), (SELECT id FROM departments WHERE department_name='Operations'));

-- One unused employee identifier so you can test self-registration immediately (staff ID: EMP-0001)
INSERT INTO employee_identifiers (staff_id, intended_name, department_id, issued_by) VALUES
('EMP-0001', 'John Employee', (SELECT id FROM departments WHERE department_name='Sales'), (SELECT id FROM users WHERE email='admin@company.com'));

INSERT INTO work_sites (site_name, latitude, longitude, radius_meters) VALUES
('Head Office - Kampala', 0.313611, 32.581111, 150);
