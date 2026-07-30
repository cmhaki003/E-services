CREATE DATABASE IF NOT EXISTS eservices_db;
USE eservices_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL,
  national_id VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('citizen','admin') NOT NULL DEFAULT 'citizen',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  service_name VARCHAR(150) NOT NULL,
  description TEXT NOT NULL,
  requirements TEXT NOT NULL
);

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  service_id INT NOT NULL,
  status VARCHAR(50) NOT NULL DEFAULT 'Pending',
  submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  comments TEXT DEFAULT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

CREATE TABLE documents (
  id INT AUTO_INCREMENT PRIMARY KEY,
  application_id INT NOT NULL,
  file_name VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO services (service_name, description, requirements) VALUES
('Birth Certificate', 'Request a birth certificate for your child or yourself.', 'National ID, birth proof document, completed application form'),
('National ID', 'Apply for a national identification card.', 'Birth certificate, passport photo, proof of residence'),
('Marriage Certificate', 'Request an official marriage certificate.', 'National ID, marriage declaration, witness details'),
('Passport', 'Apply for a passport for travel.', 'National ID, passport photo, birth certificate'),
('Driving License', 'Apply for a government driving license.', 'National ID, medical certificate, passport photo'),
('Business Registration', 'Register a new business or company.', 'Business name, owner ID, proof of address');

INSERT INTO users (first_name, last_name, email, phone, national_id, password, role) VALUES
('System', 'Administrator', 'admin@eservices.gov', '0000000000', 'ADMIN001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
