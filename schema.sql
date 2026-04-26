-- Create Database
CREATE DATABASE IF NOT EXISTS hospital;
USE hospital;

-- Doctors Table
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT CHECK (age > 0 AND age <= 120),
    experience INT CHECK (experience >= 0 AND experience < age),
    specialization VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Patients Table
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    age INT CHECK (age > 0 AND age <= 120),
    gender ENUM('Male', 'Female', 'Other'),
    contact VARCHAR(15),
    type ENUM('In-patient', 'Out-patient') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- In-Patients Table (Additional details for in-patients)
CREATE TABLE IF NOT EXISTS in_patients (
    patient_id INT PRIMARY KEY,
    admission_date DATE NOT NULL,
    ward_no VARCHAR(20),
    discharge_date DATE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT chk_dates CHECK (discharge_date IS NULL OR discharge_date >= admission_date)
);

-- Appointments Table
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    doctor_id INT,
    appointment_date DATETIME NOT NULL,
    status ENUM('Scheduled', 'Completed', 'Cancelled') DEFAULT 'Scheduled',
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL,
    -- Ensure a doctor can't have two appointments at the same time
    UNIQUE KEY unique_doctor_time (doctor_id, appointment_date),
    -- Ensure a patient can't have two appointments at the same time
    UNIQUE KEY unique_patient_time (patient_id, appointment_date)
);

-- Insert some initial sample data for doctors
INSERT INTO doctors (name, age, experience, specialization) VALUES 
('Dr. Smith', 45, 15, 'Cardiology'),
('Dr. Johnson', 38, 10, 'Pediatrics'),
('Dr. Williams', 50, 20, 'Orthopedics');
