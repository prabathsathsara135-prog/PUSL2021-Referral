# Student Management System

An individual coursework submission for **PUSL2021 — Referral Coursework (C1)**.

A fully working web-based Student Management System built with **PHP** and
**MySQL**, implementing complete **CRUD** functionality (Create, Read,
Update, Delete) for students, courses, and student course-enrollments,
behind a simple login screen.

---

## 1. Features

- **Authentication** — admin login/logout with hashed passwords (bcrypt) and PHP sessions guarding every page.
- **Students module** — add, list & search, view details, edit, delete.
- **Courses module** — add, list & search, view enrolled students, edit, delete.
- **Enrollments module** (many-to-many link between students and courses) — enroll a student in a course, list & search, edit grade/status, remove.
- **Dashboard** — live counts (total/active students, courses, enrollments) and quick links.
- **Data validation** — required fields, email format, duplicate index number/email/course code checks, on both client (HTML5) and server side.
- **Security** — PDO prepared statements everywhere (no raw string SQL, protecting against SQL injection), output escaping against XSS, password hashing with `password_hash()`/`password_verify()`.
- **Referential integrity** — foreign keys with `ON DELETE CASCADE` so deleting a student/course cleanly removes their enrollments.

## 2. Technology Stack

| Layer          | Technology                          |
|----------------|--------------------------------------|
| Server language| PHP 8.4 (PDO extension)              |
| Database       | MySQL / MariaDB 10.11                |
| Frontend       | HTML5, CSS3 (hand-written, no framework) |
| Architecture   | Procedural PHP, one file per action, shared `includes/` for layout & helpers |

## 3. Project Structure

```
student-management-system/
├── config/
│   └── database.php        # PDO connection (edit credentials here)
├── includes/
│   ├── auth.php             # session bootstrap + login guard
│   ├── functions.php        # helpers (escaping, flash messages, redirect)
│   ├── header.php           # shared page header / nav bar
│   └── footer.php           # shared page footer
├── students/
│   ├── index.php   (List / Search  – READ)
│   ├── create.php  (Add            – CREATE)
│   ├── view.php    (Details        – READ)
│   ├── edit.php    (Edit           – UPDATE)
│   └── delete.php  (Delete         – DELETE)
├── courses/          (same CRUD pattern as students/)
├── enrollments/      (same CRUD pattern - links students <-> courses)
├── assets/css/style.css
├── sql/schema.sql     # database schema + seed data
├── screenshots/       # screenshots used in the final report
├── index.php          # login page
├── dashboard.php
├── logout.php
└── README.md
```

## 4. Database Design

Four tables:

- **users** — admin accounts that can log in to the system.
- **students** — student personal & academic status records.
- **courses** — course catalogue.
- **enrollments** — junction table implementing the many-to-many relationship between `students` and `courses`, storing grade and enrollment status. Foreign keys cascade on delete.

See `sql/schema.sql` for the full DDL, constraints, and seed data (a default
admin account and a few sample students/courses/enrollments so the system is
demonstrable immediately after setup).

## 5. Setup & Run Instructions

### Prerequisites
- PHP 8.0+ with the `pdo_mysql` extension enabled
- MySQL or MariaDB server

### Steps

1. **Create the database and import the schema:**

   ```bash
   mysql -u root -p < sql/schema.sql
   ```

   This creates the `student_management_system` database, all four tables,
   and seeds an admin user plus sample students/courses/enrollments.

2. **Create a dedicated database user** (recommended) and update
   `config/database.php` with its credentials — or simply point the
   existing `$username`/`$password` properties in that file at your own
   MySQL root/user account:

   ```sql
   CREATE USER 'sms_user'@'localhost' IDENTIFIED BY 'SmsPass123!';
   GRANT ALL PRIVILEGES ON student_management_system.* TO 'sms_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Start the application** using PHP's built-in server (or deploy to
   Apache/Nginx + PHP-FPM, or place the folder inside XAMPP/WAMP's `htdocs`):

   ```bash
   php -S localhost:8000
   ```

4. **Open the browser** at `http://localhost:8000` and log in with:

   - Username: `admin`
   - Password: `admin123`

   (Change this password in a real deployment — this is a coursework demo.)

## 6. Default Login

| Username | Password |
|----------|----------|
| admin    | admin123 |

## 7. Testing Performed

The full CRUD cycle for all three modules (students, courses, enrollments)
was tested end-to-end, including:

- Creating, listing, searching, viewing, updating, and deleting records.
- Duplicate-value validation (index number, email, course code).
- Cascading delete (deleting a student removes their enrollments).
- Authentication guard (unauthenticated requests are redirected to login).
- PHP syntax linting (`php -l`) across every file with zero errors.

See the final report for the full testing log and screenshots.

## 8. Pushing to GitHub

This copy was **not** pushed to a repository automatically. To publish it
yourself:

```bash
cd student-management-system
git init
git add .
git commit -m "Initial commit: Student Management System (PUSL2021 Referral C1)"
git branch -M main
git remote add origin https://github.com/<your-username>/<your-repo-name>.git
git push -u origin main
```

Remember to make the repository **public** (or explicitly add your module
leader/evaluators as collaborators) — the coursework brief states you will
receive zero marks if evaluators cannot access the code.

Then copy the repository URL into the Final Report as required.

## 9. Author

Individual submission — PUSL2021 Referral Coursework (C1), 2025–2026.
