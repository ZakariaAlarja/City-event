-- City Events Database
-- Database name: events_city

CREATE DATABASE IF NOT EXISTS events_city;
USE events_city;

-- Users table for admin authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(50) NOT NULL,
    location VARCHAR(200) NOT NULL,
    event_date DATE NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin user (username: admin, password: admin)
INSERT INTO users (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Password hash for 'admin'

-- Insert sample events
INSERT INTO events (title, description, category, location, event_date, image) VALUES
('Summer Music Festival 2025', 'Join us for an unforgettable evening of live music featuring top local and international artists. Experience multiple stages, food trucks, and a vibrant atmosphere perfect for music lovers of all ages.', 'music', 'Central Park Arena', '2025-07-15', 'event1.jpg'),

('Tech Innovation Summit', 'A gathering of tech enthusiasts, entrepreneurs, and industry leaders discussing the latest trends in AI, blockchain, and digital transformation. Network with innovators and attend workshops.', 'culture', 'Convention Center Downtown', '2025-06-20', 'event2.jpg'),

('Family Fun Day at the Zoo', 'Bring your family for a day filled with animal encounters, interactive exhibits, face painting, and special performances. Kids under 5 enter free! Educational and entertaining for all ages.', 'family', 'City Zoo & Botanical Gardens', '2025-05-10', 'event3.jpg'),

('Marathon for Health', 'Annual city marathon promoting health and fitness. Choose from 5K, 10K, or full marathon distances. All participants receive medals and t-shirts. Registration includes timing chip.', 'sports', 'City Sports Complex', '2025-08-05', 'event4.jpg'),

('Art Exhibition: Modern Visions', 'Explore contemporary art from emerging and established artists. This exhibition showcases paintings, sculptures, and digital art exploring themes of identity and urban life.', 'culture', 'National Art Gallery', '2025-06-01', 'event5.jpg'),

('Basketball Championship Finals', 'Watch the thrilling conclusion of the regional basketball championship. Two top teams compete for the trophy. Premium seating and refreshments available.', 'sports', 'Olympic Stadium', '2025-07-22', 'event6.jpg'),

('Jazz Night Under the Stars', 'An intimate evening of smooth jazz performances in an outdoor setting. Bring blankets and enjoy world-class musicians performing classic and contemporary jazz pieces.', 'music', 'Riverside Amphitheater', '2025-06-18', 'event7.jpg'),

('Kids Science Workshop', 'Interactive science workshop for children aged 6-12. Hands-on experiments, robot building, and fun demonstrations that make learning exciting. Parent supervision required.', 'family', 'Science Museum', '2025-05-25', 'event8.jpg'),

('Food & Culture Festival', 'Celebrate diversity through food! Sample cuisines from around the world, enjoy cultural performances, traditional music, and dance. Over 50 vendors participating.', 'culture', 'Harbor Square', '2025-07-30', 'event9.jpg'),

('Charity Football Match', 'Local celebrities and sports stars unite for a charity football match. All proceeds benefit children\'s hospitals. Meet & greet session after the game.', 'sports', 'Community Stadium', '2025-06-12', 'event10.jpg');

