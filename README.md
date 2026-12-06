# BIC 21203 Web Development – Lab 5b
## Server-Side Scripting (PHP) – CRUD Form

### Student Information
- **Name:** Siti Noradratulamira Binti sarudin
- **Student ID:** CI250143
- **Course:** BIC 21203 Web Development
- **Lab:** Lab 5b – Server-Side Scripting (PHP) – CRUD Form

---

## Introduction

This repository contains my work for Lab 5b: Server-Side Scripting (PHP) – CRUD Form. The purpose of this lab is to develop a web application using HTML and PHP, connected to a MySQL database.

The application allows users to register, log in, view user records, update user information and delete records. PHP sessions are used to restrict access to protected pages until the user has logged in.

## Technologies Used
- HTML
- PHP
- MySQL
- phpMyAdmin
- CSS
- XAMPP (Apache and MySQL)
- Visual Studio Code

## Database Structure

Create a database named `Lab_5b` and a table named `users`.

The `users` table contains the following fields:

| Field | Data type | Length | Constraint |
|---|---|---:|---|
| `matric` | VARCHAR | 10 | Primary key |
| `name` | VARCHAR | 100 | NOT NULL |
| `password` | VARCHAR | 255 | NOT NULL |
| `role` | VARCHAR | 10 | NOT NULL |


## Features and Lab Tasks

### 1. User Registration

A registration form is created to collect the user's matric number, name, password and role. The PHP script inserts the submitted information into the `users` table.

![Registration form reference](assets/registration-form.png)

### 2. Display User Records

The application displays user information retrieved from the database, including the matric number, name and access level.

![User records reference](assets/users-table.png)

### 3. User Login and Authentication

A login form allows a registered user to log in. When authentication is unsuccessful, the page displays an error message. The login page also provides a link to the registration page.

![Login form reference](assets/login-form.png)

Example of an unsuccessful login message:

![Login error message reference](assets/login-error-message.png)

### 4. Update and Delete User Records

The user listing page is modified to include Update and Delete actions for each record.

![User table with update and delete actions](assets/users-table-update-delete.png)

The update form allows the selected user's name and access level to be changed.

![Update user form reference](assets/update-user-form.png)

### 5. Session Management

A PHP session is added to every protected page, except the registration page, so that pages cannot be accessed without logging in.

## Project Structure

The following is a suggested folder structure. Adjust the filenames to match the PHP files in your repository.

```text
lab5b-php-crud-form/
├── screenshots/
│   ├── database-fields.png
│   ├── database-sql-structure.png
│   ├── registration-form.png
│   ├── users-table.png
│   ├── login-form.png
│   ├── login-error-message.png
│   ├── users-table-update-delete.png
│   └── update-user-form.png
├── index.php
├── register.php
├── login.php
├── users.php
├── update.php
├── delete.php
├── logout.php
└── README.md
```

## How to Run the Project

1. Install and open XAMPP.
2. Start **Apache** and **MySQL**.
3. Open phpMyAdmin in your browser.
4. Create a database named `Lab_5b`.
5. Create the `users` table using the database structure shown above.
6. Place the project folder inside the XAMPP `htdocs` directory.
7. Update the database connection settings in the PHP configuration file, if needed.
8. Open the project in your browser using `http://localhost/your-folder-name/`.
9. Register a user, log in and test the display, update and delete functions.

> **Note:** The PHP filenames and project folder name in these instructions are examples. Change them to match the actual files in this repository. Make sure the database connection settings match your local MySQL setup.

## Learning Outcomes

After completing this lab, I gained experience in:
- Creating a MySQL database and table.
- Connecting PHP to a MySQL database.
- Using PHP to insert, retrieve, update and delete records.
- Creating registration and login forms.
- Implementing user authentication.
- Using PHP sessions to protect pages.
- Displaying database records in an HTML table.

## Conclusion

This lab helped me understand how PHP can be used for server-side web development and how it works with a MySQL database. I practised implementing the CRUD operations: Create, Read, Update and Delete. I also learned how to create registration and login functions and use PHP sessions to control access to protected pages.
