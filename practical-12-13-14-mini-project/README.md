# Practicals 12, 13 and 14: Mini Web Development Project

**Scope:** Front end and back end only

## Task
Develop a complete website for a university department with these pages: Home, About the Department, Academic Programmes, Staff Information, Students, Student Registration, Contact Us. Use HTML, PHP, and MySQL where appropriate.

## Instructions
- Write the code, run it, and demonstrate the output in a web browser.
- Keep all files for this practical inside this folder.

## How to run
1. Start **Apache** and **MySQL** in XAMPP.
2. Import `database.sql` in phpMyAdmin (it creates `department_db` with sample programmes and staff).
3. Copy this folder into `htdocs` and open `http://localhost/practical-12-13-14-mini-project/`.
4. If your MySQL password is not empty, edit `includes/db.php`.

## Structure
- `index.php`, `about.php`, `programmes.php`, `staff.php`, `students.php`, `register.php`, `contact.php`: the site pages
- `add-staff.php`, `add-programme.php`: forms for adding staff and academic programmes
- `includes/`: shared `db.php`, `header.php`, `footer.php`
- `css/style.css`: styling
- Programmes, staff, and student records are read from MySQL and can be added, edited, or deleted; registrations and contact messages are saved to MySQL.
