CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    pass_hash VARCHAR(255)
);

// Hash was created with password_hash($pw, PASSWORD_DEFAULT) when the user was added
INSERT INTO users (username, pass_hash) VALUES ('aident795', '$2y$12$WvvCTfbg0bkoMab/PB0Byu0RjGlAvDoA7hS9CQf7mJDiVQOH0BWv6');
