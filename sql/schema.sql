-- ---------------------------------------------------------------------------
-- Employee Directory - database schema
-- ---------------------------------------------------------------------------
-- Use this file to create the database and table from scratch.
-- For managed MySQL providers where the database already exists (Aiven,
-- RDS, etc.), run only the CREATE TABLE statement or import
-- sql/employee_crud.sql instead.
-- ---------------------------------------------------------------------------

CREATE DATABASE IF NOT EXISTS employee_crud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE employee_crud;

CREATE TABLE IF NOT EXISTS employees (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL,
    salary INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_employees_name (name)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
