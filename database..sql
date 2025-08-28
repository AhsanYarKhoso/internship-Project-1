CREATE DATABASE coretech_db;
USE coretech_db;

-- Create users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create services table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create team table
CREATE TABLE team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(100),
    bio TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create portfolio table
CREATE TABLE portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create messages table
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_read TINYINT(1) DEFAULT 0
);

-- Create home_content table
CREATE TABLE home_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tagline VARCHAR(255) NOT NULL,
    slider_images TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert admin user (password: admin123)
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$r3BpP.6LqW5nE2q1VZ8Jz.QS4kY7wM9XrN2cV5bT7dR3gH1vL6eW');

-- Insert sample services
INSERT INTO services (title, description) VALUES
('Web Development', 'We create responsive and modern websites using the latest technologies.'),
('Mobile Apps', 'We develop cross-platform mobile applications for iOS and Android.'),
('Digital Marketing', 'We help businesses grow with strategic digital marketing campaigns.'),
('Cloud Solutions', 'We provide scalable cloud infrastructure and migration services.');

-- Insert sample home content
INSERT INTO home_content (tagline) VALUES ('Innovative solutions for your business challenges');