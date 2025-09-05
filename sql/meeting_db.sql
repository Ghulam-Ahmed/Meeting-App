-- Create Database
CREATE DATABASE IF NOT EXISTS meetings_db;
USE meetings_db;

-- Drop tables if they exist
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS attendance;
DROP TABLE IF EXISTS meetings;
DROP TABLE IF EXISTS people;
SET FOREIGN_KEY_CHECKS = 1;

-- Table: meetings
CREATE TABLE meetings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    day VARCHAR(20) NOT NULL,
    agenda TEXT NOT NULL,
    minutes TEXT NOT NULL
);

-- Table: people (members)
CREATE TABLE people (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role ENUM('Coordinator','Member') NOT NULL DEFAULT 'Member'
);

-- Trigger: Allow only one Coordinator
DELIMITER //
CREATE TRIGGER one_coordinator_limit
BEFORE INSERT ON people
FOR EACH ROW
BEGIN
    IF NEW.role = 'Coordinator' THEN
        IF (SELECT COUNT(*) FROM people WHERE role = 'Coordinator') >= 1 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Only one Coordinator allowed.';
        END IF;
    END IF;
END;
//
DELIMITER ;

DELIMITER //
CREATE TRIGGER one_coordinator_update
BEFORE UPDATE ON people
FOR EACH ROW
BEGIN
    IF NEW.role = 'Coordinator' AND OLD.role <> 'Coordinator' THEN
        IF (SELECT COUNT(*) FROM people WHERE role = 'Coordinator') >= 1 THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Only one Coordinator allowed.';
        END IF;
    END IF;
END;
//
DELIMITER ;

-- Table: attendance
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    person_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present','Absent') NOT NULL DEFAULT 'Absent',
    FOREIGN KEY (person_id) REFERENCES people(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (person_id, date)
);

-- Insert 28 members (1 Coordinator + 27 Members)
INSERT INTO people (name, role) VALUES
('Alice Johnson', 'Coordinator'),
('Bob Smith', 'Member'),
('Charlie Brown', 'Member'),
('David Miller', 'Member'),
('Emma Davis', 'Member'),
('Frank Wilson', 'Member'),
('Grace Thompson', 'Member'),
('Henry Clark', 'Member'),
('Isabella Lewis', 'Member'),
('Jack Walker', 'Member'),
('Karen Hall', 'Member'),
('Liam Allen', 'Member'),
('Mia Young', 'Member'),
('Noah King', 'Member'),
('Olivia Wright', 'Member'),
('Paul Scott', 'Member'),
('Quinn Green', 'Member'),
('Ryan Adams', 'Member'),
('Sophia Baker', 'Member'),
('Thomas Perez', 'Member'),
('Uma Campbell', 'Member'),
('Victor Mitchell', 'Member'),
('Wendy Roberts', 'Member'),
('Xander Turner', 'Member'),
('Yara Phillips', 'Member'),
('Zachary Evans', 'Member'),
('James Carter', 'Member');
