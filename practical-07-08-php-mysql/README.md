# Practicals 7 and 8: PHP and MySQL Database

**Scope:** Front end and back end only

## Task
Design a student information management system that allows users to register students, save their information in a MySQL database, retrieve the records, and display them on a webpage.

## Instructions
- Write the code, run it, and demonstrate the output in a web browser.
- Keep all files for this practical inside this folder.

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `database.sql`.
3. Copy this folder into `htdocs` and open `http://localhost/practical-07-08-php-mysql/`.
4. If your MySQL password is not empty, edit `config.php`.

## Files
- `database.sql`: creates the database and `students` table
- `config.php`: database connection
- `register.php`: form + save to MySQL (prepared statements)
- `index.php`: retrieves and displays all records
