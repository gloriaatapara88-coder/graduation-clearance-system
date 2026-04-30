# Graduation Clearance System

A web-based system for managing student graduation clearance processes.

## Setup Instructions

### 1. Prerequisites
- WAMP Server (or XAMPP) with Apache and MySQL running
- PHP 7.0 or higher
- MySQL 5.6 or higher

### 2. Database Setup
1. Open phpMyAdmin (usually at http://localhost/phpmyadmin)
2. Create a new database named `graduation_clearance`
3. Import the `database_schema.sql` file:
   - Go to the Import tab
   - Choose the `database_schema.sql` file
   - Click Go

### 3. File Structure
The application should be placed in your web server's document root:
- WAMP: `C:\wamp64\www\gr\Graduation Clearance System\`
- Access URL: `http://localhost/gr/Graduation%20Clearance%20System/`

### 4. Default Login Credentials
- **Administrator**: username: `admin`, password: `admin123`
- **Student**: username: `student1`, password: `pass123`

## Usage

1. Start WAMP Server (Apache and MySQL)
2. Open browser and go to: `http://localhost/gr/Graduation%20Clearance%20System/welcome.php`
3. Choose Student or Administrator
4. Login with the provided credentials
5. For students: Apply for clearance and check status
6. For administrators: Review and update clearance applications

## Features

- Student login and dashboard
- Administrator dashboard for clearance management
- Multi-department clearance tracking
- Status updates with comments
- Printable clearance reports

## Database Tables

- `users` - Login credentials
- `students` - Student information
- `clearance_applications` - Clearance requests
- `clearance_status` - Department-wise clearance status