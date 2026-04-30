-- Graduation Clearance System Database Schema
-- Run this SQL script in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS graduation_clearance;
USE graduation_clearance;

-- Users table for login
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'administrator') NOT NULL
);

-- Students table
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    regno VARCHAR(20) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    faculty VARCHAR(100) NOT NULL,
    study_mode VARCHAR(50) NOT NULL,
    year_graduation YEAR NOT NULL,
    campus VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Departments table
CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- Clearance applications table
CREATE TABLE clearance_applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    status ENUM('pending', 'cleared', 'not cleared') DEFAULT 'pending',
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (student_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- Clearance status table (for each department)
CREATE TABLE clearance_status (
    status_id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    department_id INT NOT NULL,
    cleared ENUM('pending', 'cleared', 'not cleared') DEFAULT 'pending',
    comment TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (application_id, department_id),
    FOREIGN KEY (application_id) REFERENCES clearance_applications(application_id),
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
);
$2y$10$9vDvj.zv5f0dLK0Ax1gKTennM7WKVEKqEj5jKQIq2K3JqNrR6sJue', 'administrator'),
('student1', '$2y$10$eG6zaTKr5PQqwlBvY8DzSu5h1LnM9KTxI9pJ2mL3KqNwR8tU9Fzdu', 'student');

INSERT INTO departments (name) VALUES
('Library'),
('Finance'),
('Dean'),
('Sports'),
('Hostel');

INSERT INTO students (user_id, name, regno, course, faculty, study_mode, year_graduation, campus) VALUES
(2, 'John Doe', 'REG001', 'Computer Science', 'Science', 'Full Time', 2024, 'Main Campus'),
(3, 
INSERT INTO students (name, regno, course, faculty, study_mode, year_graduation, campus) VALUES
('Atapara Gloria', '2024-D011-13490', 'DIT', 'Science', 'Full Time', 2024, 'Main Campus'),
('Asienzo Irene', '2024-D011-13491', 'Business Administration', 'Business', 'Part Time', 2024, 'Rubaga Campus');