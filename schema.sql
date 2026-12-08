-- INOFST (Inventory of Stacks) — database setup
-- Import in phpMyAdmin (Import tab) or from the MySQL shell:
--   mysql -u root < schema.sql
-- The app connects as root with no password on localhost (see db.php).

CREATE DATABASE IF NOT EXISTS inventory_of_stacks
    DEFAULT CHARACTER SET utf8mb4;
USE inventory_of_stacks;

-- Accounts. role is one of: 'admin', 'stock_manager', 'user'.
-- Registration always creates 'user'; an admin promotes accounts
-- from the Users page.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender VARCHAR(20) DEFAULT NULL,
    bday DATE DEFAULT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255) NOT NULL,
    item_type VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image_path VARCHAR(255) NOT NULL DEFAULT ''
);

-- Archived items. status is 'active' until an admin deletes the row,
-- which only marks it 'deleted'.
CREATE TABLE IF NOT EXISTS archive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(255) NOT NULL,
    item_type VARCHAR(50) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image_path VARCHAR(255) NOT NULL DEFAULT '',
    archived_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) NOT NULL DEFAULT 'active'
);

CREATE TABLE IF NOT EXISTS user_activity (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    activity_time DATETIME NOT NULL
);

-- First admin: register an account on the site, then run:
--   UPDATE users SET role = 'admin' WHERE username = 'you@example.com';
