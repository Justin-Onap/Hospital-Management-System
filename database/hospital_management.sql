CREATE DATABASE IF NOT EXISTS hospital_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospital_management;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('Admin','Staff') NOT NULL DEFAULT 'Admin',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS patients (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 date_of_birth DATE NULL,
 gender ENUM('Female','Male','Other') NOT NULL DEFAULT 'Other',
 phone VARCHAR(40) NULL,
 email VARCHAR(190) NULL,
 address VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 specialty VARCHAR(120) NOT NULL,
 phone VARCHAR(40) NULL,
 email VARCHAR(190) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS appointments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 patient_id INT NOT NULL,
 doctor_id INT NOT NULL,
 appointment_date DATE NOT NULL,
 appointment_time TIME NOT NULL,
 reason VARCHAR(255) NULL,
 status ENUM('Scheduled','Completed','Cancelled') NOT NULL DEFAULT 'Scheduled',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_appointment_patient FOREIGN KEY(patient_id) REFERENCES patients(id),
 CONSTRAINT fk_appointment_doctor FOREIGN KEY(doctor_id) REFERENCES doctors(id),
 INDEX idx_doctor_schedule(doctor_id,appointment_date,appointment_time)
);

-- Demo account: admin@carepoint.test / password
-- Password hash generated with PHP password_hash('password', PASSWORD_DEFAULT).
INSERT INTO users(full_name,email,password_hash,role)
VALUES('System Administrator','admin@carepoint.test',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','Admin')
ON DUPLICATE KEY UPDATE email=email;
