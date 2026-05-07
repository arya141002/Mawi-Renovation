-- Database: mawirenovation
-- Creation Date: 2026-02-09

CREATE DATABASE IF NOT EXISTS mawirenovation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mawirenovation;

-- Table: services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-hammer',
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100) NOT NULL,
    client_position VARCHAR(100),
    company VARCHAR(100),
    testimonial TEXT NOT NULL,
    rating INT DEFAULT 5,
    image VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: projects
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    location VARCHAR(100),
    image VARCHAR(255),
    before_image VARCHAR(255),
    after_image VARCHAR(255),
    completion_date DATE,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: company_info
CREATE TABLE IF NOT EXISTS company_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    tagline VARCHAR(200),
    about TEXT,
    phone VARCHAR(20),
    whatsapp VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    facebook VARCHAR(255),
    instagram VARCHAR(255),
    logo VARCHAR(255),
    favicon VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: features
CREATE TABLE IF NOT EXISTS features (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(50) DEFAULT 'fa-check',
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data
INSERT INTO company_info (id, company_name, tagline, about, phone, whatsapp, email, address) VALUES
(1, 'MawiRenovation', 'Professional Construction Services in Malaysia', 'MawiRenovation is a leading construction company in Malaysia specializing in high-quality renovation and construction services. With years of experience and a team of skilled professionals, we deliver exceptional results for every project.', '+60123456789', '+60123456789', 'info@mawirenovation.com', 'Kuala Lumpur, Malaysia');

INSERT INTO services (title, description, icon, sort_order) VALUES
('Home Renovation', 'Complete home renovation services including kitchen, bathroom, and living room remodeling with modern designs and quality materials.', 'fa-home', 1),
('Office Renovation', 'Professional office space renovation to create productive and inspiring work environments for your business.', 'fa-building', 2),
('Electrical Work', 'Expert electrical installation and repair services including wiring, lighting, and electrical system upgrades.', 'fa-bolt', 3),
('Plumbing Services', 'Complete plumbing solutions including installation, repair, and maintenance of all plumbing systems.', 'fa-faucet', 4),
('Painting Services', 'Professional painting services for both interior and exterior surfaces with premium quality paints.', 'fa-paint-roller', 5),
('Tiling & Flooring', 'Expert tiling and flooring installation using high-quality materials for durable and beautiful finishes.', 'fa-border-all', 6);

INSERT INTO features (title, description, icon, sort_order) VALUES
('Quality Materials', 'We use only premium quality materials from trusted suppliers to ensure long-lasting results.', 'fa-check-circle', 1),
('Experienced Team', 'Our team consists of skilled professionals with years of experience in construction and renovation.', 'fa-users', 2),
('On-time Delivery', 'We respect your time and complete projects within agreed timeframes without compromising quality.', 'fa-clock', 3),
('Competitive Pricing', 'Affordable pricing with transparent quotes and no hidden costs.', 'fa-tag', 4),
('Warranty Guarantee', 'All our work comes with warranty protection for your peace of mind.', 'fa-shield-alt', 5),
('Free Consultation', 'Get free expert consultation to discuss your project requirements and budget.', 'fa-comments', 6);

INSERT INTO testimonials (client_name, client_position, company, testimonial, rating, sort_order) VALUES
('Ahmad bin Hassan', 'Property Owner', 'Residential Client', 'MawiRenovation transformed our old kitchen into a modern masterpiece. The team was professional, punctual, and the quality of work exceeded our expectations. Highly recommended!', 5, 1),
('Sarah Tan', 'Business Owner', 'Office Renovation', 'We hired MawiRenovation for our office renovation and couldn\'t be happier with the results. They understood our vision perfectly and delivered on time and within budget.', 5, 2),
('Mohd Razak', 'Homeowner', 'Home Renovation', 'The bathroom renovation was completed flawlessly. The attention to detail and craftsmanship is outstanding. Great value for money!', 5, 3);

INSERT INTO projects (title, description, category, location, completion_date, is_featured, sort_order) VALUES
('Modern Kitchen Renovation', 'Complete kitchen transformation with modern cabinets, quartz countertops, and premium appliances.', 'Residential', 'Kuala Lumpur', '2025-12-15', TRUE, 1),
('Corporate Office Space', 'Office renovation for tech startup including open workspaces and meeting rooms.', 'Commercial', 'Selangor', '2025-11-30', TRUE, 2),
('Luxury Bathroom Suite', 'High-end bathroom renovation with premium fixtures and custom tiling.', 'Residential', 'Penang', '2025-10-20', TRUE, 3);