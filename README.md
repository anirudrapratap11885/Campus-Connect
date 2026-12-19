# CampusConnect – Campus Management System

CampusConnect is a web-based Student Management System developed using Core PHP and MySQL. It provides modules for managing academic information, students, users, and attendance.

## Features

- **Academic Management**
  - Course Management
  - Stream Management
  - Semester Management
  - Section Management
  - Subject Management
  - Subject Allocation

- **Student Management**
  - Student Records
  - Student Reports

- **Attendance Management**
  - Mark Attendance
  - Update Attendance
  - View Attendance

- **User Management**
  - User Records
  - Role Management
  - User Reports

- **Forgot Password**
  - Password Reset Functionality

## Technology Stack

- PHP (Core PHP)
- MySQL
- HTML
- CSS
- JavaScript
- Bootstrap
- PDO (PHP Data Objects)

## Requirements

- XAMPP or another PHP development environment
- PHP
- MySQL
- Web Browser
- Composer (for PHPMailer dependencies)

## Installation and Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/anirudrapratap11885/Campus-Connect.git
   ```

2. Move the project into your XAMPP `htdocs` directory.

3. Start Apache and MySQL from XAMPP Control Panel.

4. Create a MySQL database named `student_management`.

5. Configure your database connection using `database_conn.example.php` as a reference. Create your local `database_conn.php` with your database credentials.

6. Install Composer dependencies for the forgot password module:

   ```bash
   cd forgot_password
   composer install
   ```

7. Open the project in your browser:

   ```text
   http://localhost/CampusConnect/
   ```

## Database Configuration

Update the database connection settings in `database_conn.php` according to your local environment.

**Note:** The actual database credentials are not included in this repository.

## Project Structure

```text
CampusConnect/
│
├── Academics/
├── Attendance/
├── Student_Module/
├── UserModule/
├── forgot_password/
├── database_conn.example.php
├── dashboard.php
├── login.php
├── logout.php
└── README.md
```

## Author

**Anirudra Pratap**

GitHub: https://github.com/anirudrapratap11885