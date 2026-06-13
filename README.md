# 📋 Task Manager — PHP MVC Portfolio Project

A full-stack **Task Management System** built with **PHP 8 (OOP, MVC)**, **MySQL**, **vanilla JavaScript**, and a custom-built **dark theme UI**. This project demonstrates real-world skills expected from a Junior/Middle PHP Developer: secure authentication, CRUD operations, server-side validation, and clean MVC architecture — all without relying on a framework.

---

## ✨ Features

- 🔐 **User Registration & Login** with hashed passwords (`password_hash` / `password_verify`)
- 🛡️ **Session-based authentication** with CSRF protection and session regeneration
- 📊 **Dashboard** with task statistics (pending / in progress / completed)
- ✅ **Task CRUD** — create, edit, delete, and list tasks
- 🔄 **Task status workflow** — Pending → In Progress → Completed
- 🔍 **Search & filter** tasks by keyword and status
- 👤 **User profile** management (update name, bio, password)
- 📱 **Responsive design** — works on desktop, tablet, and mobile
- 🌙 **Dark theme** UI built with custom CSS (no frameworks)
- 🧱 **MVC architecture** with PSR-4-style autoloading
- 🗄️ **PDO prepared statements** for all database queries
- ✅ **Server-side input validation** and error handling throughout

---

## 🛠️ Technologies Used

| Layer          | Technology                          |
|----------------|--------------------------------------|
| Backend        | PHP 8+ (OOP, MVC, PDO)               |
| Database       | MySQL 8 (InnoDB, Foreign Keys, Indexes) |
| Frontend       | HTML5, CSS3 (custom dark theme), Vanilla JavaScript |
| Architecture   | Custom MVC, PSR-4-style autoloading  |
| Security       | Prepared Statements, CSRF tokens, Password Hashing, Session Hardening |

---

## 📁 Folder Structure

```
task-manager/
├── app/
│   ├── controllers/        # Application controllers (Auth, Task, Dashboard, Profile)
│   ├── core/                # Base Controller class
│   ├── models/              # User and Task models (PDO data access)
│   └── views/                # PHP view templates
│       ├── auth/             # Login & Register pages
│       ├── dashboard/        # Dashboard view
│       ├── tasks/            # Task list, create, edit views
│       ├── profile/          # User profile view
│       ├── partials/         # Shared header/footer
│       └── errors/           # 404 page
├── config/
│   ├── app.php               # Application configuration
│   ├── database.php          # Database configuration
│   ├── Database.php           # PDO connection (singleton)
│   └── bootstrap.php          # Autoloader + session bootstrap
├── public/
│   ├── index.php             # Front controller / router
│   ├── .htaccess              # URL rewriting
│   └── assets/
│       ├── css/style.css      # Dark theme stylesheet
│       ├── js/app.js          # Vanilla JS interactions
│       └── images/
├── sql/
│   └── schema.sql             # Database schema + seed data
├── storage/
│   └── logs/                  # Application logs (gitignored)
├── docs/
│   └── screenshots/           # Screenshots for this README
├── .gitignore
└── README.md
```

---

## 🗄️ Database Schema

The schema is located in [`sql/schema.sql`](sql/schema.sql) and includes:

- **`users`** table — stores user accounts with hashed passwords
- **`tasks`** table — stores tasks, linked to users via a foreign key
- **Foreign key**: `tasks.user_id → users.id` with `ON DELETE CASCADE`
- **Indexes**: on `email` (unique), `status`, `title`, and a composite index on `(user_id, status)` for fast filtered dashboard queries

```sql
CREATE TABLE `tasks` (
    `id`            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id`       INT UNSIGNED NOT NULL,
    `title`         VARCHAR(150) NOT NULL,
    `description`   TEXT NULL,
    `status`        ENUM('pending','in_progress','completed') NOT NULL DEFAULT 'pending',
    `due_date`      DATE NULL,
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT `fk_tasks_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,

    INDEX `idx_tasks_user_id` (`user_id`),
    INDEX `idx_tasks_status` (`status`),
    INDEX `idx_tasks_title` (`title`),
    INDEX `idx_tasks_user_status` (`user_id`, `status`)
);
```

---

## 🚀 Installation Guide

### Prerequisites

- PHP **8.0+** with the `pdo_mysql` extension enabled
- MySQL **5.7+** / MariaDB
- Apache (with `mod_rewrite`) or PHP's built-in server

### 1. Clone the repository

```bash
git clone https://github.com/your-username/task-manager.git
cd task-manager
```

### 2. Import the database schema

```bash
mysql -u root -p < sql/schema.sql
```

This creates the `task_manager` database with the `users` and `tasks` tables, plus optional demo data.

> Demo login (from seed data): `demo@example.com` / `Password123`

### 3. Configure database credentials

Edit `config/database.php` or set environment variables:

```bash
export DB_HOST=127.0.0.1
export DB_NAME=task_manager
export DB_USER=root
export DB_PASS=your_password
```

### 4. Run the application

**Using PHP's built-in server** (quickest for local testing):

```bash
php -S localhost:8000 -t public
```

Then visit: **http://localhost:8000**

**Using Apache:**

Point your virtual host's document root to the `public/` folder. Ensure `mod_rewrite` is enabled so `.htaccess` routing works.

### 5. Register a new account

Visit `/register` to create your own account, or log in with the demo credentials above.

---

## 🔒 Security Highlights

- All database queries use **PDO prepared statements** — no raw SQL string concatenation
- Passwords hashed with `password_hash()` (bcrypt) and verified with `password_verify()`
- **CSRF tokens** validated on every state-changing form (login, register, create/update/delete task, profile update)
- **Session ID regeneration** on login to prevent session fixation
- All output escaped with `htmlspecialchars()` to prevent XSS
- Server-side validation on every form input (length, format, type, allowed values)
- Tasks are always scoped to `user_id` — users cannot view or modify another user's tasks

---

## 📸 Screenshots

> Add your own screenshots to `docs/screenshots/` and reference them below.

| Login | Dashboard |
|-------|-----------|
| ![Login](docs/screenshots/login.png) | ![Dashboard](docs/screenshots/dashboard.png) |

| Task List | Create Task |
|-----------|-------------|
| ![Tasks](docs/screenshots/tasks.png) | ![Create Task](docs/screenshots/create-task.png) |

---

## 🧭 Routes Overview

| Method | Route             | Description                  |
|--------|-------------------|-------------------------------|
| GET    | `/login`          | Show login form               |
| POST   | `/login`          | Authenticate user              |
| GET    | `/register`       | Show registration form         |
| POST   | `/register`       | Create new account              |
| POST   | `/logout`         | Destroy session                 |
| GET    | `/dashboard`      | User dashboard with stats        |
| GET    | `/tasks`          | List/search/filter tasks         |
| GET    | `/tasks/create`   | Show create-task form             |
| POST   | `/tasks/create`   | Save new task                      |
| GET    | `/tasks/edit?id=` | Show edit-task form                 |
| POST   | `/tasks/update`   | Update an existing task              |
| POST   | `/tasks/delete`   | Delete a task                         |
| GET    | `/profile`        | View/edit profile                      |
| POST   | `/profile/update` | Update profile and password             |

---

## 🗺️ Possible Improvements

- AJAX-based live search and inline status updates
- Task pagination for large lists
- Email verification on registration
- Task categories/tags and due-date reminders
- Unit tests with PHPUnit

---

## 📄 License

This project is open-source and available for educational and portfolio purposes under the [MIT License](LICENSE).
