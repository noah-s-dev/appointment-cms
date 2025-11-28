-- Appointment Reminder CMS Database Schema
-- Created: 2025-08-08

-- Create database
CREATE DATABASE IF NOT EXISTS appointment_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE appointment_cms;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- Appointments table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    location VARCHAR(255),
    notes TEXT,
    status ENUM('upcoming', 'completed', 'canceled') DEFAULT 'upcoming',
    reminder_sent BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_user_date (user_id, appointment_date)
);

-- Create a view for upcoming appointments
CREATE VIEW upcoming_appointments AS
SELECT 
    a.id,
    a.user_id,
    a.title,
    a.description,
    a.appointment_date,
    a.appointment_time,
    a.location,
    a.notes,
    a.status,
    a.created_at,
    u.username,
    u.first_name,
    u.last_name,
    CONCAT(a.appointment_date, ' ', a.appointment_time) as full_datetime
FROM appointments a
JOIN users u ON a.user_id = u.id
WHERE a.status = 'upcoming'
AND a.appointment_date >= CURDATE()
ORDER BY a.appointment_date ASC, a.appointment_time ASC;

-- Create a view for today's appointments
CREATE VIEW todays_appointments AS
SELECT 
    a.id,
    a.user_id,
    a.title,
    a.description,
    a.appointment_date,
    a.appointment_time,
    a.location,
    a.notes,
    a.status,
    a.created_at,
    u.username,
    u.first_name,
    u.last_name,
    CONCAT(a.appointment_date, ' ', a.appointment_time) as full_datetime
FROM appointments a
JOIN users u ON a.user_id = u.id
WHERE a.appointment_date = CURDATE()
ORDER BY a.appointment_time ASC;

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('admin', 'admin@example.com', '$2y$10$cjBrFoFw5JpCcSKjPN5o.esi7zKY5yhDJsk/J1Tws82iprE6a34wW', 'Admin', 'User');

-- Insert sample appointments for demonstration
INSERT INTO appointments (user_id, title, description, appointment_date, appointment_time, location, notes, status) VALUES
(1, 'Doctor Appointment', 'Annual checkup with Dr. Smith', CURDATE(), '09:00:00', 'Medical Center, Room 101', 'Bring insurance card', 'upcoming'),
(1, 'Team Meeting', 'Weekly project review meeting', CURDATE(), '14:00:00', 'Conference Room A', 'Prepare status report', 'upcoming'),
(1, 'Dentist Appointment', 'Teeth cleaning', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:30:00', 'Dental Clinic', 'No eating 2 hours before', 'upcoming'),
(1, 'Client Presentation', 'Present new project proposal', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:00:00', 'Client Office', 'Bring presentation materials', 'upcoming'),
(1, 'Gym Session', 'Personal training session', DATE_SUB(CURDATE(), INTERVAL 1 DAY), '18:00:00', 'Fitness Center', 'Completed workout', 'completed');

