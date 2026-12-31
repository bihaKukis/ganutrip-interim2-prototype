CREATE DATABASE IF NOT EXISTS ganutrip
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE ganutrip;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    role ENUM('customer', 'staff') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS tour_packages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    location VARCHAR(160) NOT NULL,
    price_per_person DECIMAL(10,2) NOT NULL,
    duration_hours INT UNSIGNED NOT NULL,
    departure_time TIME NOT NULL,
    departure_jetty VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    highlights TEXT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    active BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    reference_code VARCHAR(30) NOT NULL UNIQUE,
    customer_id INT UNSIGNED NOT NULL,
    package_id INT UNSIGNED NOT NULL,
    tour_date DATE NOT NULL,
    passengers INT UNSIGNED NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    notes TEXT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    receipt_path VARCHAR(255) NULL,
    reviewed_at TIMESTAMP NULL,
    review_note TEXT NULL,
    status ENUM('Pending Review', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending Review',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id),
    FOREIGN KEY (package_id) REFERENCES tour_packages(id)
);

ALTER TABLE tour_packages
    ADD COLUMN IF NOT EXISTS capacity INT UNSIGNED NOT NULL DEFAULT 12 AFTER duration_hours;

ALTER TABLE bookings
    ADD COLUMN IF NOT EXISTS receipt_path VARCHAR(255) NULL AFTER total_amount,
    ADD COLUMN IF NOT EXISTS reviewed_at TIMESTAMP NULL AFTER receipt_path,
    ADD COLUMN IF NOT EXISTS review_note TEXT NULL AFTER reviewed_at;

INSERT INTO users (name, email, password_hash, phone, role) VALUES
('Demo Customer', 'customer@ganutrip.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '013-0000001', 'customer'),
('Demo Staff', 'staff@ganutrip.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '013-0000002', 'staff');

INSERT INTO tour_packages
(name, location, price_per_person, duration_hours, departure_time, departure_jetty, description, highlights, image_url)
VALUES
('Pulau Redang Snorkeling Day Trip', 'Pulau Redang, Terengganu', 135.00, 6, '08:30', 'Jeti Syahbandar, Kuala Terengganu',
 'A full day boat trip to the crystal-clear reefs around Pulau Redang.',
 'Return boat transfer\nSnorkeling equipment\n3 snorkeling checkpoints\nPacked lunch',
 '/assets/images/tour_redang_snorkeling_1798686107302.jpg'),
('Pulau Kapas Beach & Reef Hop', 'Pulau Kapas, Marang / Kuala Terengganu', 85.00, 4, '09:30', 'Jeti Syahbandar, Kuala Terengganu',
 'Relaxed half-day outing to the calm shallow bays of Pulau Kapas.',
 'Return coastal boat ride\nLife jackets\nFree time at beach\nBasic snorkeling gear',
 '/assets/images/tour_kapas_island_1798686107441.jpg'),
('Kuala Terengganu River Cruise', 'Sungai Terengganu & Drawbridge', 45.00, 2, '16:30', 'Jeti Taman Tamadun Islam',
 'Scenic afternoon cruise passing the Crystal Mosque and Kuala Terengganu Drawbridge.',
 '2-hour river sightseeing\nPhoto stops\nSheltered seating\nHeritage commentary',
 '/assets/images/tour_terengganu_river_1798686107940.jpg');
