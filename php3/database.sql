CREATE DATABASE php3_lab;
USE php3_lab;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE student (
    id INT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    dob DATE NOT NULL,
    age INT NOT NULL,
    department VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    other_info TEXT
);