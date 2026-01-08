CREATE DATABASE IF NOT EXISTS resort_db;
USE resort_db;

-- Users table (admin + users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user'
);

-- Bookings table with payment amount
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    room_type VARCHAR(50),
    checkin DATE,
    checkout DATE,
    amount INT NOT NULL
);

-- Insert admin and user
INSERT INTO users (email, password, role) VALUES 
('admin@example.com', 'admin123', 'admin'),
('user@example.com', 'user123', 'user');
