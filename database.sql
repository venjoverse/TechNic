
CREATE DATABASE IF NOT EXISTS clinet
    CHARACTER SET utf8mb4;

USE clinet;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(120) NOT NULL UNIQUE,
    student_id VARCHAR(30) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dob DATE NOT NULL,
    name VARCHAR(80) NOT NULL DEFAULT '',
    photo VARCHAR(150) NOT NULL DEFAULT '',
    role ENUM('student', 'staff', 'doctor', 'admin') NOT NULL DEFAULT 'student'
);

CREATE TABLE medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    requirements TEXT NOT NULL,
    rx TINYINT NOT NULL DEFAULT 0,
    in_stock TINYINT NOT NULL DEFAULT 1,
    image VARCHAR(100) NOT NULL DEFAULT ''
);

CREATE TABLE staff_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    position VARCHAR(60) NOT NULL,
    days VARCHAR(80) NOT NULL,
    image VARCHAR(100) NOT NULL DEFAULT '',
    user_id INT NULL
);

CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    body TEXT NOT NULL
);

CREATE TABLE settings (
    k VARCHAR(30) PRIMARY KEY,
    v TEXT NOT NULL
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(160) NOT NULL,
    visit_date DATE NOT NULL,
    visit_time VARCHAR(5) NOT NULL DEFAULT '',
    staff_id INT NULL,
    reason VARCHAR(500) NOT NULL,
    status ENUM('Pending', 'Approved', 'Declined') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    body VARCHAR(1000) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO medicines (
    name,
    description,
    requirements,
    rx,
    image
) VALUES
    (
        'Amoxicillin',
        'Antibiotic for bacterial infections such as respiratory tract and ear infections.',
        'Prescription from a doctor is required. Bring your school ID.',
        1,
        'images/m1.svg'
    ),
    (
        'Paracetamol',
        'Used to relieve mild to moderate pain such as headaches and toothaches, and fever.',
        'Present your school ID, tell the nurse your symptoms and allergies, then sign the logbook.',
        0,
        'images/m2.svg'
    ),
    (
        'Cetirizine',
        'Used to relieve allergy symptoms such as sneezing and itching. May cause drowsiness.',
        'Present your school ID and tell the nurse about allergies and other medicines.',
        0,
        'images/m3.svg'
    ),
    (
        'Oral rehydration salts',
        'Used to replace fluids lost from diarrhea or vomiting.',
        'Present your school ID and describe your symptoms to the nurse.',
        0,
        'images/m4.svg'
    );

INSERT INTO staff_members (
    name,
    position,
    days,
    image
) VALUES
    ('Name', 'Doctor', 'Mon, Wed, Fri', 'images/d1.svg'),
    ('Name', 'Nurse', 'Mon to Fri', 'images/d2.svg');

INSERT INTO services (name) VALUES
    ('Consultation'),
    ('First aid'),
    ('Blood pressure and temperature check'),
    ('Over-the-counter medicine');

INSERT INTO settings VALUES (
    'hours',
    'Sample: Monday to Friday, 8:00 AM to 5:00 PM'
);

INSERT INTO announcements (body) VALUES (
    'Sample data: clinic staff must confirm medicines, hours and names before students rely on them.'
);

-- Admin account: username admin, password Admin@123 (change it after logging in)

INSERT INTO users (
    email,
    student_id,
    password,
    dob,
    name,
    role
)
VALUES (
    'admin@technic.local',
    'admin',
    '$2y$10$qLLnPssWXa7NXqC8aO72/e5Wno1WH7nrKEu2/bM1uIqtWfHn9asWa',
    '2000-01-01',
    'Administrator',
    'admin'
)
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    role = 'admin',
    name = 'Administrator';
