-- Import this file in phpMyAdmin (Import tab) or run: mysql -u root -p < database.sql
CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  matric_no VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  gender ENUM('Male','Female') NOT NULL,
  department VARCHAR(100) NOT NULL,
  dob DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
