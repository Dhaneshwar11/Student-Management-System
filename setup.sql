-- =============================================
--  Student Management System - Database Setup
--  Run this in phpMyAdmin before starting
-- =============================================

CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    name      VARCHAR(100) NOT NULL,
    roll_no   VARCHAR(20)  NOT NULL UNIQUE,
    class     VARCHAR(20)  NOT NULL,
    email     VARCHAR(100),
    phone     VARCHAR(15),
    address   TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data
INSERT INTO students (name, roll_no, class, email, phone, address) VALUES
('Rahul Sharma',  '2024001', 'Class 10', 'rahul@school.com',  '9876543210', 'Pune, Maharashtra'),
('Priya Patel',   '2024002', 'Class 11', 'priya@school.com',  '9876543211', 'Mumbai, Maharashtra'),
('Amit Desai',    '2024003', 'Class 9',  'amit@school.com',   '9876543212', 'Nashik, Maharashtra'),
('Sneha Kulkarni','2024004', 'Class 12', 'sneha@school.com',  '9876543213', 'Nagpur, Maharashtra'),
('Rohan Joshi',   '2024005', 'Class 8',  'rohan@school.com',  '9876543214', 'Aurangabad, Maharashtra');
