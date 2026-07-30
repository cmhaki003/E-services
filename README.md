# e-Services Burundi

## Overview

e-Services Burundi is a web-based government service platform designed to help citizens request public services online without visiting offices in person. The system allows citizens to register, submit service applications, upload documents, track their applications, and receive in-app notifications. Government employees can manage applications, services, users, and notifications through an admin dashboard.

## Project Purpose

The main goal of the system is to digitalize government services in Burundi by providing:

- an online portal for citizens to request government services
- a secure way to upload supporting documents
- real-time tracking of application progress
- a simple admin interface for government staff

## Main Features

### Public Pages
- Home page with modern landing design
- Services information page
- Contact information page

### Citizen Features
- User registration
- User login
- Dashboard overview
- Apply for government services
- Upload required documents
- Track application status
- View notifications
- Edit profile details

### Admin Features
- Admin login
- View dashboard statistics
- Manage applications
- Update application status
- Add comments to applications
- Manage services
- View users
- Send notifications

## Technologies Used

### Frontend
- HTML5
- CSS3
- Vanilla JavaScript

### Backend
- PHP 8+

### Database
- MySQL

## Project Structure

```text
e-services/
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── apply.php
├── track.php
├── profile.php
├── services.php
├── contact.php
├── admin/
│   ├── dashboard.php
│   ├── applications.php
│   ├── services.php
│   ├── users.php
│   ├── notifications.php
├── css/
├── js/
├── includes/
├── uploads/
├── database/
└── README.md
```

## Database

The project uses a MySQL database named `eservices_db`.

The SQL schema and sample data are stored in:
- [database/eservices.sql](database/eservices.sql)

## Installation and Setup

1. Install XAMPP or any local PHP + MySQL server.
2. Place the project folder in the web root, such as:
   - `C:\xampp\htdocs\E-service`
3. Start Apache and MySQL in XAMPP.
4. Import the SQL file from [database/eservices.sql](database/eservices.sql) into MySQL.
5. Open the app in your browser:
   - `http://localhost/E-service/index.php`

## Default Admin Account

A default administrator account is included in the SQL file:

- Email: `admin@eservices.gov`
- Password: `password`

## Notes

- Passwords are stored securely using PHP password hashing.
- Prepared statements are used for database queries.
- The project is designed to be simple, readable, and suitable for a final year Software Engineering project.

## Future Improvements

Possible enhancements for the system include:
- digital signatures
- role-based permission refinement
- advanced reporting and analytics
- mobile app version
