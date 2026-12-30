# Salon Management System

A full-stack web application designed for women's beauty salons, featuring a public-facing website and a comprehensive administration dashboard.

## Project Overview

This project provides an integrated platform for presenting salon services, showcasing beauty work, managing appointments, and maintaining website content through an administrative panel.

## Frontend Features

- Responsive salon website
- Homepage with salon information
- Beauty services presentation
- Photo gallery and portfolio
- Online appointment booking
- Customer-facing interface

## Backend Features

- Administrative dashboard
- Appointment and booking management
- Service management
- Gallery management
- Website content and settings management
- Administrative access control

## Screenshots

### Public Website

**Homepage**

![Homepage](screenshots/homepage.jpg)

**Services**

![Services](screenshots/services.jpg)

**Gallery**

![Gallery](screenshots/gallery.jpg)

### Admin Dashboard

**Dashboard**

![Admin Dashboard](screenshots/admin-dashboard.jpg)

**Booking Management**

![Booking Management](screenshots/bookings-management.jpg)

**Services Management**

![Services Management](screenshots/services-management.jpg)

## Technology Stack

- PHP
- CodeIgniter 3
- MySQL
- JavaScript
- HTML5
- CSS3
- Bootstrap

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/mohsen-sojoudi/salon-management-system.git
   ```

2. Place the project in your local web server directory.

3. Create a MySQL database.

4. Import the database schema and sample data from:

   `application/views/install/includes/sql/latest.sql`

5. Copy the example configuration files:

   - `application/config/config.example.php` to `application/config/config.php`
   - `application/config/database.example.php` to `application/config/database.php`

6. Configure the database connection and application base URL.

7. Start Apache and MySQL.

8. Open the application in your browser.

## Access

**Public Website**

`http://localhost/salon/`

**Admin Login**

`http://localhost/salon/auth/login`

Demo credentials will be documented after configuring and testing a dedicated demo account.

## Developer

**Mohsen Sojoudi**

GitHub: https://github.com/mohsen-sojoudi

---

This project is part of a software development portfolio demonstrating full-stack web development and custom business management systems.