CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    grade VARCHAR(5) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, course, grade) VALUES
('Aarav Sharma', 'aarav@example.com', 'PHP & Laravel', 'A'),
('Priya Patel', 'priya@example.com', 'Full Stack Dev', 'B+'),
('Rohan Mehta', 'rohan@example.com', 'Backend Dev', 'A-');
