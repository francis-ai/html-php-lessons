-- Import in phpMyAdmin (Import tab) or run: mysql -u root -p < database.sql
CREATE DATABASE IF NOT EXISTS department_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE department_db;

CREATE TABLE IF NOT EXISTS programmes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  level VARCHAR(50) NOT NULL,
  duration VARCHAR(50) NOT NULL,
  description TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS staff (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  title VARCHAR(100) NOT NULL,
  specialization VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  matric_no VARCHAR(30) NOT NULL UNIQUE,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  gender ENUM('Male','Female') NOT NULL,
  programme_id INT UNSIGNED NOT NULL,
  dob DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (programme_id) REFERENCES programmes(id)
);

CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  subject VARCHAR(200) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO programmes (name, level, duration, description) VALUES
('B.Sc. Computer Science', 'Undergraduate', '4 years', 'Core computing: programming, algorithms, databases, operating systems and software engineering.'),
('B.Sc. Software Engineering', 'Undergraduate', '4 years', 'Design, build, test and maintain large software systems using modern engineering practices.'),
('B.Sc. Cyber Security', 'Undergraduate', '4 years', 'Securing networks, systems and data, with ethical hacking and digital forensics.'),
('M.Sc. Computer Science', 'Postgraduate', '18 months', 'Advanced study and research in artificial intelligence, data science and distributed systems.');

INSERT INTO staff (full_name, title, specialization, email) VALUES
('Prof. Adewale Johnson', 'Head of Department', 'Artificial Intelligence', 'a.johnson@example.edu'),
('Dr. Ngozi Okafor', 'Senior Lecturer', 'Database Systems', 'n.okafor@example.edu'),
('Dr. Ibrahim Musa', 'Lecturer I', 'Cyber Security', 'i.musa@example.edu'),
('Mrs. Funke Adeyemi', 'Lecturer II', 'Web Technologies', 'f.adeyemi@example.edu');
