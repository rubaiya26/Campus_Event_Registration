-- =====================================================
-- Campus Event Registration System
-- Database script for MySQL Workbench
-- Run this whole file once (lightning bolt button)
-- =====================================================

CREATE DATABASE IF NOT EXISTS campus_events;
USE campus_events;

-- delete old tables first (child tables first) so the script can be run again
DROP TABLE IF EXISTS registration_log;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS users;


-- -----------------------------------------------------
-- Table 1: users (students who can log in)
-- -----------------------------------------------------
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL
);


-- -----------------------------------------------------
-- Table 2: events (campus events)
-- -----------------------------------------------------
CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(100) NOT NULL
);


-- -----------------------------------------------------
-- Table 3: registrations
-- one row for every registration
-- status is 'registered' or 'cancelled'
-- -----------------------------------------------------
CREATE TABLE registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'registered',
    registered_at DATETIME NOT NULL,
    cancelled_at DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);


-- -----------------------------------------------------
-- Table 4: registration_log
-- every registration and every cancellation is
-- saved here with the date and time (history/trace)
-- action is 'REGISTERED' or 'CANCELLED'
-- user_id    = the student account that was logged in
-- full_name and student_id = the details written in the form
-- -----------------------------------------------------
CREATE TABLE registration_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT NOT NULL,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    action VARCHAR(20) NOT NULL,
    action_time DATETIME NOT NULL,
    FOREIGN KEY (registration_id) REFERENCES registrations(registration_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (event_id) REFERENCES events(event_id)
);


-- -----------------------------------------------------
-- Sample data: students
-- password for all of them is: student123
-- (the password is saved as a hash, not as plain text)
-- -----------------------------------------------------
INSERT INTO users (student_id, full_name, email, password) VALUES
('2021001', 'Rahim Uddin', 'rahim@example.com', '$2y$10$EG9pR4Wtbry7LoFAVsjRAeK8qjN2vPb488p0YtMtWXuI0pViwrL/y'),
('2021002', 'Karim Hasan', 'karim@example.com', '$2y$10$EG9pR4Wtbry7LoFAVsjRAeK8qjN2vPb488p0YtMtWXuI0pViwrL/y'),
('2021003', 'Nusrat Jahan', 'nusrat@example.com', '$2y$10$EG9pR4Wtbry7LoFAVsjRAeK8qjN2vPb488p0YtMtWXuI0pViwrL/y');


-- -----------------------------------------------------
-- Sample data: events
-- dates are set from today's date so the events are
-- always "upcoming" whenever you run this script
-- -----------------------------------------------------
INSERT INTO events (title, description, event_date, event_time, venue) VALUES
('Annual Tech Fest', 'A full day of programming contests, robotics demos and tech talks by industry guests.', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '10:00:00', 'Main Auditorium'),
('Career Fair', 'Meet company representatives, drop your CV and learn about internships and jobs.', DATE_ADD(CURDATE(), INTERVAL 9 DAY), '09:30:00', 'Campus Ground Floor Hall'),
('Inter-University Debate Competition', 'Student teams from different universities debate on current topics.', DATE_ADD(CURDATE(), INTERVAL 14 DAY), '14:00:00', 'Seminar Room 3'),
('Cultural Night', 'An evening of music, dance and drama performed by our students.', DATE_ADD(CURDATE(), INTERVAL 20 DAY), '18:00:00', 'Open Air Stage'),
('Web Development Workshop', 'A hands-on workshop for beginners about HTML, CSS, PHP and MySQL.', DATE_ADD(CURDATE(), INTERVAL 25 DAY), '11:00:00', 'Computer Lab 2');
