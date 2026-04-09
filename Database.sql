CREATE DATABASE IF NOT EXISTS roja_order_system;
USE roja_order_system;

CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    fullname VARCHAR(100)
);

INSERT INTO admin (username, password, fullname) VALUES 
('admin', '0192023a7bbd73250516f069df18b500', 'Administrator');

CREATE TABLE