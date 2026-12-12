CREATE DATABASE IF NOT EXISTS roomreserve_db;
USE roomreserve_db;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS rooms;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user'
);

CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_name VARCHAR(100) NOT NULL,
    capacity INT NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Available'
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    booking_date DATE NOT NULL,
    purpose VARCHAR(255) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Confirmed',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

INSERT INTO users (username, password, role) VALUES
('admin', 'admin123', 'admin'),
('ali', '123456', 'user'),
('siti', '123456', 'user');

INSERT INTO rooms (room_name, capacity, status) VALUES
('Discussion Room A', 6, 'Available'),
('Seminar Hall B', 30, 'Available'),
('Meeting Room C', 10, 'Available');

INSERT INTO bookings (user_id, room_id, booking_date, purpose, status) VALUES
(2, 1, '2026-12-15', 'Ali Group Study', 'Active'),
(3, 2, '2026-12-16', 'Siti Project Briefing', 'Active');