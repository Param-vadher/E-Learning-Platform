# 📚 PU Learning - Online Learning Management System

<div align="center">

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge)

**A comprehensive online learning management system (LMS) built with PHP, MySQL, and Bootstrap 5.**

[Features](#-features) • [Demo](#-demo) • [Installation](#-installation) • [Usage](#-usage) • [Contributing](#-contributing)

</div>

---

## 🌟 Overview

PU Learning is a full-featured Learning Management System designed for educational institutions and online learning platforms. It provides a complete solution for managing courses, enrollments, and user interactions with an intuitive admin panel and responsive user interface.

## ✨ Features

### 👨‍🎓 Student Features
- **User Registration & Authentication** - Secure account creation with password hashing
- **Course Catalog** - Browse and search available courses
- **Course Enrollment** - One-click enrollment in courses
- **Personal Dashboard** - View enrolled courses and track progress
- **My Courses** - Manage enrollments, mark courses as complete
- **Profile Management** - Update personal information
- **Course Reviews** - Rate and review completed courses
- **Search Functionality** - Find courses by name or category

### 👨‍💼 Admin Features
- **Analytics Dashboard** - Overview of platform statistics and activity
- **User Management** - View, manage, and delete user accounts
- **Course Management** - Create, edit, and delete courses with images
- **Enrollment Management** - Monitor and update enrollment statuses
- **Reports & Statistics** - Track enrollments and user engagement
- **Secure Admin Panel** - Protected authentication system

## 🛠️ Technologies Used

- **Backend:** PHP 7.4+
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **Server:** XAMPP (Apache + MySQL)

## 📁 Project Structure

```
E-L/
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   ├── manage_courses.php
│   ├── manage_enrollments.php
│   └── manage_users.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── img/
│   │   └── (course images)
│   └── js/
│       └── script.js
├── database/
│   └── pu_learning.sql
├── includes/
│   ├── config.php
│   ├── footer.php
│   ├── header.php
│   └── session.php
├── user/
│   ├── dashboard.php
│   ├── enroll_course.php
│   ├── login.php
│   ├── logout.php
│   ├── my_courses.php
│   ├── register.php
│   └── view_courses.php
├── about.php
├── contact.php
├── index.php
└── README.md
```

## 🚀 Installation Guide

### Prerequisites
- XAMPP (or any PHP development environment)
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Modern web browser

### Step-by-Step Installation

1. **Install XAMPP**
   - Download XAMPP from [https://www.apachefriends.org](https://www.apachefriends.org)
   - Install and start Apache and MySQL services

2. **Clone/Download Project**
   ```bash
   # Place the project in XAMPP's htdocs folder
   C:\xampp\htdocs\E-L
   ```

3. **Create Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Create a new database named `pu_learning`
   - Import the SQL file: `database/pu_learning.sql`

4. **Configure Database Connection**
   - Open `includes/config.php`
   - Update database credentials if needed (default: root/no password)

5. **Access the Application**
   - Open your browser and visit: `http://localhost/E-L`

## 👤 Default Login Credentials

### Admin Account
- **Username:** admin
- **Password:** password
- **Admin Panel:** `http://localhost/E-L/admin/login.php`

### User Account
- Users can register themselves through the registration page
- **Registration:** `http://localhost/E-L/user/register.php`

## 📊 Database Schema

### Tables
1. **users** - Stores user information
2. **admins** - Stores admin credentials
3. **courses** - Stores course details
4. **enrollments** - Tracks user course enrollments

## 🎨 Key Features Explained

### User Side
- **Registration:** New users can create accounts with email verification
- **Login/Logout:** Secure authentication with password hashing
- **Dashboard:** Personalized view of enrolled courses and statistics
- **Course Browsing:** View all available courses with details
- **Enrollment:** Easy one-click enrollment in courses
- **My Courses:** Manage enrolled courses, mark as complete or drop

### Admin Side
- **Dashboard:** Overview of users, courses, and enrollments
- **User Management:** View and manage registered users
- **Course Management:** Add, edit, and delete courses
- **Enrollment Management:** Monitor and update enrollment statuses

## 🔒 Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention using `mysqli_real_escape_string()`
- Session-based authentication
- Protected admin and user areas
- CSRF protection through form validation

## 🎯 Usage Guide

### For Students
1. Register an account
2. Login to your dashboard
3. Browse available courses
4. Enroll in courses of interest
5. Track your progress in "My Courses"

### For Administrators
1. Login to admin panel
2. Add/manage courses
3. Monitor user enrollments
4. View platform statistics
5. Manage user accounts

## 🔧 Configuration

### Site Configuration
Edit `includes/config.php` to change:
- Database credentials
- Site name and URL
- Session settings

### Customization
- **Styles:** Modify `assets/css/style.css`
- **Scripts:** Update `assets/js/script.js`
- **Images:** Add course images to `assets/img/`

## 📱 Responsive Design

The platform is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Check XAMPP MySQL is running
   - Verify database name and credentials in `config.php`

2. **Page Not Found**
   - Ensure project is in `htdocs/E-L` folder
   - Check Apache is running in XAMPP

3. **Images Not Displaying**
   - Place images in `assets/img/` folder
   - Use correct filename in course data

## 🔄 Future Enhancements

- [ ] User profile management
- [ ] Course categories and filters
- [ ] Search functionality
- [ ] Email notifications
- [ ] Course ratings and reviews
- [ ] File upload for course materials
- [ ] Quiz and assessment features
- [ ] Payment integration
- [ ] Certificate generation
- [ ] Forum/Discussion board

## 📄 License

This project is open-source and available for educational purposes.

## 👨‍💻 Developer

Developed as a learning management system for PU Learning.

## 📞 Support

For issues or questions:
- Email: info@pulearning.com
- Phone: +92-300-1234567

## 🙏 Acknowledgments

- Bootstrap for the UI framework
- Bootstrap Icons for icon set
- XAMPP for development environment
- PHP and MySQL communities

---

**Version:** 1.0.0  
**Last Updated:** November 2025

---

## 📝 Notes

- Keep your database credentials secure
- Regularly backup your database
- Update passwords for production use
- Test all features before deployment
- Monitor error logs for issues

**Happy Learning! 📚✨**
