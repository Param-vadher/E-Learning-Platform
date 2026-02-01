-- PU Learning Database Schema
-- Created: 2025-11-04

CREATE DATABASE IF NOT EXISTS PULR;
USE PULR;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin Table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(150) NOT NULL,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    duration VARCHAR(50),
    instructor VARCHAR(100),
    image VARCHAR(255) DEFAULT 'default-course.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Enrollments Table
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'completed', 'dropped') DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (user_id, course_id)
);

-- Insert Default Admin
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@pulearning.com');
-- Default password: password

-- Insert Sample Courses
INSERT INTO courses (course_name, course_code, description, duration, instructor, image) VALUES
('Web Development Fundamentals', 'WEB101', 'Learn HTML, CSS, JavaScript and build modern websites from scratch.', '12 weeks', 'Prof. John Smith', 'web-dev.jpg'),
('Python Programming', 'PY101', 'Master Python programming from basics to advanced concepts.', '10 weeks', 'Dr. Sarah Johnson', 'python.jpg'),
('Database Management Systems', 'DB201', 'Learn SQL, database design, and management techniques.', '8 weeks', 'Prof. Michael Brown', 'database.jpg'),
('Digital Marketing', 'MKT301', 'Comprehensive course on SEO, social media, and content marketing.', '6 weeks', 'Emma Wilson', 'marketing.jpg'),
('Mobile App Development', 'MOB401', 'Build Android and iOS apps using modern frameworks.', '14 weeks', 'Dr. James Lee', 'mobile-dev.jpg'),
('Data Science & Analytics', 'DS501', 'Learn data analysis, visualization, and machine learning basics.', '16 weeks', 'Prof. Lisa Chen', 'data-science.jpg');
