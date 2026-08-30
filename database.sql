-- GPLuxe Database Setup
-- Run this SQL to create the database and tables

CREATE DATABASE IF NOT EXISTS gpluxe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gpluxe_db;

-- Contacts table (for form submissions)
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    service VARCHAR(100),
    preferred_date DATE,
    message TEXT,
    status ENUM('new', 'contacted', 'scheduled', 'completed') DEFAULT 'new',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    title VARCHAR(255),
    company VARCHAR(255),
    quote TEXT NOT NULL,
    avatar VARCHAR(500),
    rating INT DEFAULT 5,
    active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (active),
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Portfolio/Experience table
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    category VARCHAR(100),
    description TEXT,
    location VARCHAR(255),
    year INT,
    scope VARCHAR(100),
    image_url VARCHAR(500),
    active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (active),
    INDEX idx_year (year),
    INDEX idx_sort (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample testimonials
INSERT INTO testimonials (name, title, company, quote, avatar, rating, sort_order) VALUES
('Alexandre Dubois', 'CEO', 'Hôtel Majestic', 'Iván transformed our hotel's narrative entirely. Within months, we saw a 40% increase in ultra-premium bookings. His understanding of luxury is unmatched.', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&q=80', 5, 1),
('Victoria Sterling', 'Private Client', 'Monaco', 'The private event he curated for our anniversary was beyond imagination. Every guest still speaks of it as the evening of their lives.', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80', 5, 2),
('Marco Rossi', 'Chef Proprietor', 'L'Or', 'Our restaurant opening was covered by every major publication in Europe. Iván doesn't just create buzz—he creates desire.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80', 5, 3);

-- Insert sample portfolio items
INSERT INTO portfolio (title, category, description, location, year, scope, image_url, sort_order) VALUES
('The Pinnacle of Prestige', 'Monaco Grand Prix', 'Orchestrated the exclusive hospitality experience for a select group of UHNW individuals during the Monaco Grand Prix weekend. Private yacht viewing, Michelin-starred dining, and bespoke entertainment curated to perfection.', 'Monaco', 2024, 'Full Curation', 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920&q=80', 1),
('A New Standard in Hospitality', 'Dubai Launch', 'Led the communication strategy for the grand opening of a landmark luxury hotel in Dubai's most prestigious district. The launch generated unprecedented media coverage and established the property as the destination of choice for global elites.', 'Dubai, UAE', 2024, 'Brand Strategy', 'https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?w=1920&q=80', 2),
('Where Fashion Meets Exclusivity', 'Paris Fashion Week', 'Curated an intimate dinner series during Paris Fashion Week, bringing together designers, collectors, and cultural icons in settings that matched the creativity of the collections themselves.', 'Paris, France', 2024, 'Event Curation', 'https://images.unsplash.com/photo-1559339352-11d035aa65de?w=1920&q=80', 3);
