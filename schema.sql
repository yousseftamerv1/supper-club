-- schema.sql - import this file in phpMyAdmin (Import tab) to create everything.

-- One row per reservation
CREATE TABLE IF NOT EXISTS reservations (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    dinner     VARCHAR(150) NOT NULL,
    guests     INT NOT NULL,
    notes      TEXT,
    status     ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Admin accounts (passwords are stored as hashes, never as plain text)
CREATE TABLE IF NOT EXISTS admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Login: username "admin", password "admin123" (change it before real use!)
INSERT INTO admins (username, password_hash) VALUES ('admin', '$2y$10$OFagmuXCsAqSS9LkdG/qpugESB1ku8zGJtz9enYO/d4kuh8AaQ83i');

-- Two sample reservations so the admin page is not empty (you can delete them)
INSERT INTO reservations (full_name, email, phone, dinner, guests, notes) VALUES
('Sara Ahmed', 'sara@example.com', '01012345678', 'Smoke & Embers - Fri 15 Jan 2027', 2, 'No nuts please'),
('Karim Nour', 'karim@example.com', '01198765432', 'Salt & Tide - Fri 12 Feb 2027', 4, '');
