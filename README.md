# Donation Management Project

## Overview
A simple **PHP & MySQL** web application to handle donations and user registration.  
Donors can submit their details to donate, and users can register via a signup form.

## Project Files
- **donate.php** – Donor form with fields: First Name, Last Name, Gender, Email, Address, Phone, City, Donation Amount. Saves data to `donor` table and shows a success message.
- **signup.php** – User registration form with fields: First Name, Last Name, Gender, Email, City, Phone. Saves data to `signup` table and shows a success message.

## Technology Stack
- Frontend: HTML, CSS  
- Backend: PHP  
- Database: MySQL  

## Features
- Donor registration with complete details  
- User signup form for records  
- Data saved in MySQL  
- Basic HTML5 validation  
- Success messages after submission  

## Limitations / Future Improvements
- No password system for signup  
- SQL Injection prevention missing (use prepared statements)  
- Backend validation missing  
- Can be extended with login, dashboards, donation history, etc.

## Database Setup
```sql
CREATE DATABASE donation_system;

CREATE TABLE donor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    email VARCHAR(100) NOT NULL,
    address TEXT,
    phone VARCHAR(20),
    city VARCHAR(50),
    donation_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE signup (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    email VARCHAR(100) NOT NULL,
    city VARCHAR(50),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
