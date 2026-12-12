-- Online Bridal Shop System - schema (MySQL / MariaDB, 3NF)
-- Run: mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS bridal_shop
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bridal_shop;

DROP TABLE IF EXISTS fittings;
DROP TABLE IF EXISTS rentals;
DROP TABLE IF EXISTS dresses;
DROP TABLE IF EXISTS users;

-- 1. users: registration / login (password stored as password_hash())
CREATE TABLE users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','customer') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_username (username),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- 2. dresses: the catalogue
CREATE TABLE dresses (
  dress_id     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name         VARCHAR(100) NOT NULL,
  size         VARCHAR(10)  NOT NULL,
  color        VARCHAR(40)  NOT NULL,
  rental_price DECIMAL(10,2) NOT NULL,          -- price per day
  available    TINYINT(1)   NOT NULL DEFAULT 1,
  description  VARCHAR(500) NULL,                -- optional extra details
  image        VARCHAR(100) NULL,                -- optional uploaded photo (file name only)
  PRIMARY KEY (dress_id),
  KEY idx_dresses_search (name, color, size),
  CONSTRAINT chk_dress_price CHECK (rental_price >= 0)
) ENGINE=InnoDB;

-- 3. rentals: a customer (bride) rents a dress for a date range
CREATE TABLE rentals (
  rental_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  dress_id    INT UNSIGNED NOT NULL,
  customer_id INT UNSIGNED NOT NULL,
  start_date  DATE NOT NULL,
  end_date    DATE NOT NULL,
  total       DECIMAL(10,2) NOT NULL DEFAULT 0,
  status      ENUM('pending','confirmed','active','returned','cancelled') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (rental_id),
  KEY idx_rentals_dress (dress_id),
  KEY idx_rentals_customer (customer_id),
  CONSTRAINT fk_rentals_dress    FOREIGN KEY (dress_id)    REFERENCES dresses (dress_id) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT fk_rentals_customer FOREIGN KEY (customer_id) REFERENCES users   (user_id)  ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT chk_rental_dates CHECK (end_date >= start_date)
) ENGINE=InnoDB;

-- 4. fittings: fitting appointments attached to a rental
CREATE TABLE fittings (
  fitting_id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  rental_id    INT UNSIGNED NOT NULL,
  fitting_date DATETIME NOT NULL,
  notes        VARCHAR(255) NULL,
  completed    TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (fitting_id),
  KEY idx_fittings_rental (rental_id),
  CONSTRAINT fk_fittings_rental FOREIGN KEY (rental_id) REFERENCES rentals (rental_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;
