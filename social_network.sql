-- Database: social_network
CREATE DATABASE IF NOT EXISTS social_network;
USE social_network;

DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    profile_pic VARCHAR(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    description TEXT,
    image VARCHAR(255),
    likes INT DEFAULT 0,
    dislikes INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Demo user
INSERT INTO users (full_name, email, password, age, profile_pic) VALUES
('Demo User', 'demo@social.com', '$2b$12$e1qwlzDXH.zJCbOg44DZE.JueZaSOCgcpyXVo/GhNBRtl.e2tp6/a', 22, 'default.png');

-- Sample posts for demo user (user_id = 1)
INSERT INTO posts (user_id, description, image, likes, dislikes) VALUES
(1, 'Hello! This is the first demo post.', 'sample1.png', 2, 0),
(1, 'Another sample post with image.', 'sample2.png', 1, 1);
