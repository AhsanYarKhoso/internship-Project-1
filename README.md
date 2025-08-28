## CoreTech Innovations - Dynamic Company Website
## Project Overview

CoreTech Innovations is a fully dynamic website built with PHP and MySQL that allows administrators to manage all website content through an intuitive admin panel. The website features a modern, responsive design with smooth animations and interactive elements.

## Features

Frontend Features

Responsive Design: Works perfectly on desktop, tablet, and mobile devices

Modern UI: Clean, professional design with smooth animations

Dynamic Content: All content managed through admin panel

Image Slider: Auto-rotating hero banner with multiple slides

Contact Form: Functional contact form with backend processing

## Admin Panel Features

Secure Authentication: Admin login system with session management

Content Management: Full CRUD operations for services, team, portfolio

Message Management: View and manage contact form submissions

Image Upload: Support for uploading team and portfolio images

Responsive Dashboard: Statistics and quick overview of website content



## Technology Stack
Frontend: HTML5, CSS3, JavaScript, Bootstrap 5

Backend: PHP 7.4+

Database: MySQL

Server: Apache (XAMPP/WAMP)

Icons: Font Awesome 6



## Project Structure

text
coretech-innovations/
├── index.php              # Home page
├── about.php              # About page
├── services.php           # Services page
├── portfolio.php          # Portfolio page
├── contact.php            # Contact page
├── admin/                 # Admin panel
│   ├── index.php          # Admin login
│   ├── dashboard.php      # Admin dashboard
│   ├── manage_services.php # Manage services
│   ├── manage_team.php    # Manage team members
│   ├── manage_portfolio.php # Manage portfolio
│   ├── manage_home.php    # Manage home content
│   ├── messages.php       # View messages
│   ├── register.php       # Admin registration
│   ├── reset_password.php # Password reset
│   └── logout.php         # Logout script
├── includes/              # PHP includes
│   ├── header.php         # Site header
│   ├── footer.php         # Site footer
│   ├── auth.php           # Authentication functions
│   ├── functions.php      # Utility functions
│   └── database.php       # Database connection
├── config/
│   └── database.php       # Database configuration
├── assets/
│   ├── css/
│   │   ├── style.css      # Main stylesheet
│   │   └── admin.css      # Admin panel styles
│   ├── js/
│   │   ├── main.js        # Main JavaScript
│   │   └── admin.js       # Admin panel JavaScript
│   └── uploads/
│       ├── portfolio/     # Portfolio images
│       └── team/          # Team member images
└── setup_database.php     # Database setup script




## Installation & Setup

Prerequisites

XAMPP or WAMP server installed

PHP 7.4 or higher

MySQL 5.7 or higher

## Place in Web Server Directory

Extract the project to htdocs (XAMPP) or www (WAMP) folder

Example: C:\xampp\htdocs\coretech-innovations\

## Configure Database

Open config/database.php

Update database credentials if different from default:





## This will create the database and all necessary tables

It will also create an admin user with credentials:

Username: admin

Password: admin123

Create Upload Directories

Manually create these directories if they don't exist:



## Access the Website

Main website: http://localhost/coretech-innovations/

Admin panel: http://localhost/coretech-innovations/admin/

### Admin Access
After setup, you can access the admin panel with:

URL: http://localhost/coretech-innovations/admin/

Username: admin

Password: admin123