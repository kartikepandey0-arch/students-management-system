CREATE DATABASE IF NOT EXISTS student_mgmt CHARACTER SET utf8mb4;
USE student_mgmt;

CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Default login: username = admin , password = admin123
-- (hash below corresponds to "admin123")
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$3fXhGhyCp513vYHR/o5wWuM6PPOlxhPNnVfHPlkEsUDD1DUsQKe1S');

CREATE TABLE IF NOT EXISTS students (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    course      VARCHAR(100) DEFAULT '',
    photo       VARCHAR(255) DEFAULT '',
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, course) VALUES
('Aarav Sharma', 'aarav.sharma@example.com', 'B.Tech CSE'),
('Priya Singh', 'priya.singh@example.com', 'B.Tech ECE'),
('Rohan Gupta', 'rohan.gupta@example.com', 'BCA'),
('Sneha Verma', 'sneha.verma@example.com', 'MCA'),
('Karan Mehta', 'karan.mehta@example.com', 'B.Tech CSE');
