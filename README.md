# Smart OMS — Setup Guide

## Requirements
- PHP 8.0+
- MySQL 5.7+ or MariaDB 10+
- Apache/Nginx with mod_rewrite (XAMPP / Laragon work great)

## Quick Start

### 1. Import the database
Open **phpMyAdmin** → run `smart_oms_setup.sql`  
This creates the `smart_oms` database with all tables and sample data.

### 2. Configure database credentials
Edit `config/Database.php` and update:
```php
private $host = 'localhost';
private $db   = 'smart_oms';
private $user = 'root';      // your MySQL username
private $pass = '';          // your MySQL password
```

### 3. Place files in your web server root
Copy the `smart-oms/` folder to:
- XAMPP: `C:/xampp/htdocs/smart-oms/`
- Laragon: `C:/laragon/www/smart-oms/`

### 4. Open in browser
```
http://localhost/smart-oms/
```

## Default Login
| Field    | Value          |
|----------|----------------|
| Email    | admin@oms.com  |
| Password | password123    |

## File Structure
```
smart-oms/
├── config/Database.php          ← PDO connection (Singleton)
├── classes/
│   ├── User.php                 ← login(), createUser(), count()
│   ├── Customer.php             ← CRUD methods
│   └── Order.php                ← create(), getAllWithDetails() (JOIN)
├── controllers/
│   ├── AuthController.php       ← handles login / register POST
│   ├── CustomerController.php   ← handles customer POST/GET actions
│   └── OrderController.php     ← handles order POST/GET actions
├── views/
│   ├── dashboard.php
│   ├── customers.php
│   ├── orders.php
│   ├── reports.php              ← JOIN query results
│   ├── about.php
│   └── developers.php
├── includes/
│   ├── header.php               ← navbar + session alerts
│   ├── footer.php
│   └── auth_check.php           ← session guard
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── index.php                    ← login page
├── logout.php
└── smart_oms_setup.sql          ← run this first!
```

## Grading Checklist
- ✅ Login required (auth_check.php on every protected page)
- ✅ Password hashing with `password_hash()` / `password_verify()`
- ✅ Foreign keys: orders → customers, orders → users
- ✅ JOIN query displayed on Reports page
- ✅ OOP classes: User, Customer, Order + Database (Singleton)
- ✅ Full CRUD on Customers
- ✅ Bootstrap 5 UI with navbar, cards, tables, modals
