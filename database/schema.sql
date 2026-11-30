CREATE DATABASE IF NOT EXISTS pharmacy_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pharmacy_inventory;

CREATE TABLE IF NOT EXISTS users (
  user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
  supplier_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  contact_person VARCHAR(150) NULL,
  phone VARCHAR(40) NULL,
  email VARCHAR(190) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS medicines (
  medicine_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock_qty INT UNSIGNED NOT NULL DEFAULT 0,
  expiry_date DATE NULL,
  supplier_id INT UNSIGNED NULL,
  CONSTRAINT fk_medicine_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(supplier_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_medicine_name (name), INDEX idx_medicine_expiry (expiry_date)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales (
  sale_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  medicine_id INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  sale_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  cashier_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_sale_medicine FOREIGN KEY (medicine_id) REFERENCES medicines(medicine_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_sale_cashier FOREIGN KEY (cashier_id) REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_sales_date (sale_date)
) ENGINE=InnoDB;
