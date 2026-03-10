# 🎓 Student Assignment Submission Portal

A role-based academic management system built using **Core PHP and MySQL** that allows teachers to create assignments, students to submit them, and administrators to manage the platform.

---

## 🚀 Features

### 🔐 Authentication System
- Secure login & registration
- Password hashing using bcrypt
- Role-based access control

### 👨‍🏫 Teacher Dashboard
- Create assignments with deadlines
- Upload reference materials
- View student submissions
- Download submitted files
- Grade assignments and provide feedback

### 👨‍🎓 Student Dashboard
- View available assignments
- Submit assignment files (PDF, DOC, ZIP)
- Track submission status
- View grades and teacher feedback

### 👨‍💼 Admin Dashboard
- Manage users (add/remove students & teachers)
- View all assignments and submissions
- Platform analytics overview

---

## 🛠 Tech Stack

Backend  
- PHP (Core PHP)

Database  
- MySQL

Frontend  
- HTML  
- Tailwind CSS (CDN)

Other  
- JavaScript (basic interactions)

---

## 📂 Project Structure

student_assignment_portal/

config/ # Database connection
auth/ # Login, register, logout
admin/ # Admin dashboard & management
teacher/ # Assignment creation & grading
student/ # Assignment viewing & submission
includes/ # Shared components (header, footer, auth checks)
uploads/ # Uploaded assignments & submissions
assets/ # CSS files
index.php # Entry point
database.sql # Database schema


---

## ⚙️ Installation

1. Clone the repository

```bash
git clone https://github.com/yourusername/student-assignment-portal.git

Move the project to your local server

Example for XAMPP:

C:/xampp/htdocs/student_assignment_portal

Create database

Database name:

assignment_portal

Import the database.sql file.

Configure database connection

Edit:

config/db.php

Example:

$host = 'localhost';
$db   = 'assignment_portal';
$user = 'root';
$pass = '';

Run the project

Open:

http://localhost/student_assignment_portal
🔑 Demo Accounts
Role	Email	Password
Admin	admin@example.com
	password
Teacher	teacher@example.com
	password
Student	student1@example.com
	password
