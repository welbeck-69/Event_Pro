CREATE DATABASE IF NOT EXISTS eventpro_db;
USE eventpro_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  phone VARCHAR(30),
  password VARCHAR(255) NOT NULL,
  role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(160) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT,
  location VARCHAR(180),
  price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  image VARCHAR(255),
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(160) NOT NULL,
  category VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  image VARCHAR(255),
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_id INT,
  service_id INT,
  event_date DATE NOT NULL,
  location VARCHAR(180) NOT NULL,
  guest_count INT NOT NULL DEFAULT 1,
  total_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status ENUM('pending', 'approved', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE SET NULL,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

CREATE TABLE activity_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT,
  action VARCHAR(120) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO events (title, category, description, location, price)
VALUES
('Classic Wedding Package', 'Wedding', 'Full wedding event planning package.', 'Lagos', 450000.00),
('Corporate Conference', 'Corporate', 'Conference planning and hall setup.', 'Abuja', 320000.00),
('Birthday Celebration', 'Social', 'Birthday event planning and decoration.', 'Port Harcourt', 180000.00);

INSERT INTO services (name, category, description, price)
VALUES
('Catering Service', 'Food', 'Food and refreshment service.', 150000.00),
('Decoration Service', 'Design', 'Stage and venue decoration.', 120000.00),
('Photography Service', 'Media', 'Photo and video event coverage.', 100000.00),
('Venue Setup', 'Logistics', 'Seating, stage, tent, and venue layout setup.', 85000.00),
('Sound System', 'Audio', 'Speakers, microphones, mixer, and sound support.', 95000.00),
('Ushering Service', 'Protocol', 'Guest reception, ushering, and event flow support.', 70000.00);
