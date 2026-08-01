CREATE DATABASE IF NOT EXISTS letterboxd_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE letterboxd_local;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Movies Table (100% Local Storage)
CREATE TABLE IF NOT EXISTS movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    release_year INT NOT NULL,
    director VARCHAR(255),
    genre VARCHAR(100),
    poster_url VARCHAR(500),
    overview TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reviews Table
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    movie_id INT NOT NULL,
    rating DECIMAL(2,1) CHECK (rating >= 0.5 AND rating <= 5.0),
    review_text TEXT,
    watched_date DATE NOT NULL,
    liked TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

-- Seed Demo User (Password: password123)
INSERT INTO users (id, username, email, password_hash) 
VALUES (1, 'cinemaphile', 'demo@example.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1e.5XJ5M2sYp7vH/R.a7O5kP18K33ly')
ON DUPLICATE KEY UPDATE id=id;

-- Seed Sample Movies
INSERT INTO movies (title, release_year, director, genre, poster_url, overview) VALUES
('Inception', 2010, 'Christopher Nolan', 'Sci-Fi', 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=500&q=80', 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea.'),
('The Dark Knight', 2008, 'Christopher Nolan', 'Action', 'https://images.unsplash.com/photo-1509198397868-475647b2a1e5?w=500&q=80', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological tests.'),
('Pulp Fiction', 1994, 'Quentin Tarantino', 'Crime', 'https://images.unsplash.com/photo-1518173946687-a4c8a383392e?w=500&q=80', 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.');