# TeamHub: HR Management Portal

A secure, responsive HR portal built with **PHP** and **MySQL**. It lets an organization manage employee records and control who can access the system, with a live dashboard, fast search and a clean modern interface.

> Built as a final project to demonstrate full-stack fundamentals: authentication, CRUD operations, database design and web security best practices.

---

## Screenshots

### Home Page
![TeamHub Home Page](<img width="881" height="508" alt="home" src="https://github.com/user-attachments/assets/07b66b13-cfa0-4c79-9cb2-f28b9edce1f1" />
)

---

## Features

| Area | What it does |
|------|--------------|
| **Landing page** | Public home page with a hero section and feature highlights |
| **Authentication** | Register, login and logout with session handling |
| **Dashboard** | Live statistics (total users, active users, employees, cities) and recently added employees |
| **Employee management** | Add, edit, delete and search employees (by name, city or email) |
| **User management** | Enable, disable or delete portal users (you cannot modify your own account) |
| **Validation** | Server-side validation for email, password length, matching passwords and 10-digit contact numbers |
| **UI** | Responsive layout, flash messages, status badges, mobile-friendly tables |

---

## Tech Stack

- **Backend:** PHP 8+ (procedural, `mysqli`)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (no frameworks, custom stylesheet)
- **Server:** Apache (XAMPP / WAMP / LAMP)

---

## Security Highlights

- **Password hashing** with `password_hash()` and `password_verify()`
- **Automatic upgrade** of legacy plain-text passwords to hashes on first login
- **Prepared statements** for every SQL query (protection against SQL injection)
- **CSRF tokens** on every state-changing form
- **Output escaping** with `htmlspecialchars()` (protection against XSS)
- **Session ID regeneration** on login (protection against session fixation)
- **POST-only** delete and status-change actions
- Employee passwords are never selected or displayed

---

## Project Structure

```
teamhub/
├── index.php          # Public landing page
├── register.php       # Create an account
├── login.php          # Login
├── logout.php         # Logout
├── dashboard.php      # Statistics and recent employees
├── employees.php      # Employee list, search and delete
├── employee_form.php  # Add / edit employee
├── users.php          # Enable, disable and delete users
├── auth.php           # Session, login guard, CSRF and escaping helpers
├── layout.php         # Shared header, footer and flash messages
├── dbconfig.php       # Database connection
├── style.css          # Stylesheet
├── testdata.sql       # Database schema and sample data
└── screenshots/       # Images used in this README
```

---

## Installation

### Requirements
- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB
- Apache (XAMPP, WAMP, MAMP or LAMP)

### Steps

1. **Copy the project** into your web server folder, for example `C:\xampp\htdocs\teamhub\`.
2. **Start** Apache and MySQL from the XAMPP control panel.
3. **Import the database**
   - Open `http://localhost/phpmyadmin`
   - Go to the **Import** tab, choose `testdata.sql` and click **Go**
   - This creates the `testdata` database with the `login1` and `employee` tables.
4. **Check the database settings** in `dbconfig.php`:
   ```php
   $con = mysqli_connect("localhost", "root", "", "testdata");
   ```
5. **Open the app:** `http://localhost/teamhub/`

---

## Demo Accounts

| Email | Password |
|-------|----------|
| `jay@gmail.com` | `123456` |
| `parin@gmail.com` | `33445555` |

You can also create your own account from the **Register** page.

---

## Database Schema

**`login1`** (portal users)

| Column | Type | Notes |
|--------|------|-------|
| `User_Id` | int | Primary key, auto increment |
| `username` | varchar(40) | |
| `email` | varchar(50) | Unique |
| `password` | varchar(255) | Hashed |
| `status` | varchar(30) | `Enable` or `Disable` |

**`employee`**

| Column | Type | Notes |
|--------|------|-------|
| `emp_id` | int | Primary key, auto increment |
| `emp_name` | varchar(30) | |
| `area` | varchar(60) | |
| `city` | varchar(40) | |
| `email` | varchar(40) | |
| `contactno` | bigint(10) | |
| `password` | varchar(255) | Legacy column, not used by the app |

---

## Before Deploying to a Live Server

- Remove the two `display_errors` lines in `dbconfig.php`.
- Use a dedicated database user with a strong password instead of `root` with an empty password.
- Serve the site over **HTTPS**.
- Consider adding roles (admin and staff) so that not every registered user can manage other users.

---

## Future Improvements

- Pagination for long lists
- Role-based access control (admin / staff)
- User profile and "change password" page
- Forgot-password flow by email
- CSV export of employees
- Activity log of who changed what

---

## Author

**Your Name**
Email: your.email@example.com
GitHub: github.com/your-username
LinkedIn: linkedin.com/in/your-profile

---

## License

This project is for educational and portfolio purposes.
