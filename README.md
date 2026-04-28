# Student Management System

A simple CRUD application built with PHP and MySQL.

## Features
- Add, edit, delete and view students
- Form validation
- Secure database queries using PDO prepared statements

## Requirements
- XAMPP (Apache + MySQL + PHP)
- PHP 7.x or above

## Setup

1. Clone or download this repo into your XAMPP `htdocs` folder
2. Start Apache and MySQL from the XAMPP control panel
3. Open `phpMyAdmin` and run the `setup.sql` file to create the database and seed data
4. Visit `http://localhost/student_crud/` in your browser

## Project Structure

```
student_crud/
├── classes/
│   ├── Database.php   # DB connection using PDO
│   └── Student.php    # CRUD operations
├── views/
│   └── layout.php     # Main list view
├── index.php          # Home page (Read)
├── create.php         # Add student (Create)
├── edit.php           # Edit student (Update)
├── setup.sql          # Database setup
└── style.css          # Styles
```

## Built With
- PHP
- MySQL
- PDO
