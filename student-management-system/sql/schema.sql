-- =====================================================================
-- Student Management System - Database Schema
-- PUSL2021 Referral Coursework (C1)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS student_management_system;
USE student_management_system;

-- ---------------------------------------------------------------------
-- Application database user
-- Matches the credentials hardcoded in config/database.php.
-- Run this file as a MySQL user with privileges to create users
-- (e.g. `mysql -u root -p < sql/schema.sql`) and this is created for you.
-- ---------------------------------------------------------------------
CREATE USER IF NOT EXISTS 'sms_user'@'localhost' IDENTIFIED BY 'SmsPass123!';
GRANT ALL PRIVILEGES ON student_management_system.* TO 'sms_user'@'localhost';
FLUSH PRIVILEGES;

-- ---------------------------------------------------------------------
-- Table: users  (system administrators / staff who log in to the app)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    user_id      INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,   -- stored as a bcrypt hash
    full_name    VARCHAR(100) NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: students
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
    student_id     INT AUTO_INCREMENT PRIMARY KEY,
    index_number   VARCHAR(20)  NOT NULL UNIQUE,
    first_name     VARCHAR(50)  NOT NULL,
    last_name      VARCHAR(50)  NOT NULL,
    email          VARCHAR(100) NOT NULL UNIQUE,
    phone          VARCHAR(20),
    date_of_birth  DATE,
    gender         ENUM('Male','Female','Other') DEFAULT 'Other',
    address        VARCHAR(255),
    enrollment_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    status         ENUM('Active','Inactive','Graduated') NOT NULL DEFAULT 'Active',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: courses
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS courses (
    course_id      INT AUTO_INCREMENT PRIMARY KEY,
    course_code    VARCHAR(20)  NOT NULL UNIQUE,
    course_name    VARCHAR(150) NOT NULL,
    credits        INT NOT NULL DEFAULT 3,
    department     VARCHAR(100),
    description    TEXT,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table: enrollments  (junction table: many-to-many students <-> courses)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS enrollments (
    enrollment_id   INT AUTO_INCREMENT PRIMARY KEY,
    student_id      INT NOT NULL,
    course_id       INT NOT NULL,
    enrollment_date DATE NOT NULL DEFAULT (CURRENT_DATE),
    grade           VARCHAR(5) DEFAULT NULL,   -- e.g. A, B+, TBA
    status          ENUM('Enrolled','Completed','Dropped') NOT NULL DEFAULT 'Enrolled',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_enrollment_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    CONSTRAINT fk_enrollment_course  FOREIGN KEY (course_id)  REFERENCES courses(course_id)  ON DELETE CASCADE,
    CONSTRAINT uq_student_course UNIQUE (student_id, course_id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Seed data: default admin user
-- Username: admin   Password: admin123  (hashed below with PHP password_hash)
-- The hash below corresponds to the plaintext password "admin123"
-- ---------------------------------------------------------------------
INSERT INTO users (username, password, full_name)
VALUES ('admin', '$2y$12$zMRXlNN3GMDNMsOFBlf.SO/L3wn5N4/5xlDbhNArST726fO127ZN6', 'System Administrator')
ON DUPLICATE KEY UPDATE username = username;

-- ---------------------------------------------------------------------
-- Seed data: sample courses
-- ---------------------------------------------------------------------
INSERT INTO courses (course_code, course_name, credits, department, description) VALUES
('CS101', 'Introduction to Programming', 3, 'Computing', 'Fundamentals of programming using a modern language.'),
('CS201', 'Database Systems', 4, 'Computing', 'Relational database design, SQL, and normalization.'),
('CS301', 'Web Application Development', 4, 'Computing', 'Building dynamic web applications with server-side scripting.'),
('MA101', 'Mathematics for Computing', 3, 'Mathematics', 'Discrete mathematics and statistics for computing students.')
ON DUPLICATE KEY UPDATE course_name = VALUES(course_name);

-- ---------------------------------------------------------------------
-- Seed data: sample students
-- ---------------------------------------------------------------------
INSERT INTO students (index_number, first_name, last_name, email, phone, date_of_birth, gender, address, enrollment_date, status) VALUES
('COBSCCOMP24.1/001', 'Nimal', 'Perera', 'nimal.perera@example.com', '0771234567', '2001-03-12', 'Male', '12 Galle Road, Colombo', '2024-01-15', 'Active'),
('COBSCCOMP24.1/002', 'Kamala', 'Silva', 'kamala.silva@example.com', '0779876543', '2000-11-05', 'Female', '45 Kandy Road, Kandy', '2024-01-15', 'Active'),
('COBSCCOMP24.1/003', 'Suresh', 'Fernando', 'suresh.fernando@example.com', '0712223344', '2001-07-22', 'Male', '8 Lake Road, Negombo', '2024-01-15', 'Active')
ON DUPLICATE KEY UPDATE first_name = VALUES(first_name);

-- ---------------------------------------------------------------------
-- Seed data: sample enrollments
-- ---------------------------------------------------------------------
INSERT INTO enrollments (student_id, course_id, enrollment_date, grade, status) VALUES
(1, 1, '2024-01-20', 'A', 'Completed'),
(1, 2, '2024-01-20', NULL, 'Enrolled'),
(2, 1, '2024-01-20', 'B+', 'Completed'),
(3, 3, '2024-01-20', NULL, 'Enrolled')
ON DUPLICATE KEY UPDATE grade = VALUES(grade);
