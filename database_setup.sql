-- Simple Database Setup for Student Management System
-- Run this in phpMyAdmin

-- Create database
CREATE DATABASE IF NOT EXISTS student_mangment_system;
USE student_mangment_system;

-- Create students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    class VARCHAR(50),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create teachers table
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(100),
    qualification VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create courses table
CREATE TABLE courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_name VARCHAR(150) NOT NULL,
    description TEXT,
    credits INT DEFAULT 3,
    department VARCHAR(100),
    teacher_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    user_type ENUM('admin', 'teacher', 'student') DEFAULT 'student',
    student_id INT NULL,
    teacher_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- Create enrollments table (Many-to-Many relationship between students and courses)
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE DEFAULT CURRENT_DATE,
    grade VARCHAR(2) DEFAULT NULL,
    status ENUM('Enrolled', 'Completed', 'Dropped') DEFAULT 'Enrolled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, course_id)
);

-- Insert sample data
INSERT INTO students (name, email, phone, class, address) VALUES 
('Rahul Sharma', 'rahul@example.com', '9876543210', 'B.Tech CS', 'Mumbai'),
('Pooja Verma', 'pooja@example.com', '9876543211', 'B.Sc Math', 'Delhi'),
('Amit Kumar', 'amit@example.com', '9876543212', 'MBA', 'Bangalore');

INSERT INTO teachers (name, email, phone, subject, qualification) VALUES 
('Dr. Priya Singh', 'priya@example.com', '9876543220', 'Computer Science', 'Ph.D'),
('Prof. Rajesh Kumar', 'rajesh@example.com', '9876543221', 'Mathematics', 'M.Sc'),
('Dr. Meera Patel', 'meera@example.com', '9876543222', 'Physics', 'Ph.D');

INSERT INTO courses (course_code, course_name, description, credits, department, teacher_id) VALUES 
('CS101', 'Introduction to CS', 'Basic programming concepts', 3, 'Computer Science', 1),
('MATH101', 'Calculus I', 'Differential calculus', 4, 'Mathematics', 2),
('PHY101', 'Physics I', 'Classical mechanics', 4, 'Physics', 3);

INSERT INTO users (username, password, name, user_type, student_id, teacher_id) VALUES 
('admin', 'admin123', 'Administrator', 'admin', NULL, NULL),
('teacher1', 'teacher123', 'Dr. Priya Singh', 'teacher', NULL, 1),
('student1', 'student123', 'Rahul Sharma', 'student', 1, NULL);

-- Insert sample enrollments
INSERT INTO enrollments (student_id, course_id, enrollment_date, status) VALUES 
(1, 1, '2024-01-15', 'Enrolled'),
(1, 2, '2024-01-15', 'Enrolled'),
(2, 2, '2024-01-15', 'Enrolled'),
(3, 3, '2024-01-15', 'Enrolled');

-- Show results
SELECT 'Database created successfully!' as message;
SELECT COUNT(*) as total_students FROM students;
SELECT COUNT(*) as total_teachers FROM teachers;
SELECT COUNT(*) as total_courses FROM courses;
SELECT COUNT(*) as total_enrollments FROM enrollments;

-- Show relationships
SELECT 'Students and their courses:' as info;
SELECT s.name as student_name, c.course_name, t.name as teacher_name
FROM students s
JOIN enrollments e ON s.id = e.student_id
JOIN courses c ON e.course_id = c.id
JOIN teachers t ON c.teacher_id = t.id;
