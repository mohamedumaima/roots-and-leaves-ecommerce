# Roots & Leaves – Nursery & Agro Equipment E-Commerce Website

A full-stack e-commerce web application built with **HTML5, CSS3, Tailwind CSS, Vanilla JavaScript, PHP 8 (PDO), and MariaDB/MySQL (InnoDB)** for a planting nursery and agricultural equipment store.

**Developer:** M L Umaima (`col62825`)

---

## Live Front-End Demo (GitHub Pages)

- **Portal Home:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/
- **Front-End Storefront (Custom CSS + JS):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/index.html
- **Registration Validation Demo:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/register.html
- **Tailwind CSS Catalogue:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/04_Tailwind_Prototype/catalogue.html

---

## Source Code Structure

```text
├── index.html                     # GitHub Pages landing portal
├── 03_Frontend_Prototype/         # Responsive HTML5, Custom CSS & JavaScript storefront (13 pages)
├── 04_Tailwind_Prototype/         # Equivalent Tailwind CSS catalogue & registration pages
├── 05_Backend_Application/        # Full PHP 8 + PDO web application & role-protected admin portal (23 PHP files)
└── 06_Database/                   # Importable 3NF relational SQL schema & seed scripts (local & shared hosting)
```

---

## Key Application Features

- **Customer Storefront:** Product browsing, parameterised keyword search, category & availability filtering, product details & care guides, guest-to-customer session shopping cart, Cash on Delivery (COD) transactional checkout with `SELECT ... FOR UPDATE` stock locking, and customer order history isolation.
- **Administrator Portal:** Role-based access control (`HTTP 403` for non-admin users), store KPI dashboard with low-stock alerts, product CRUD with image MIME/size validation and soft-deactivation for ordered items, category CRUD with foreign-key protection, and order status workflow (`Pending → Processing → Dispatched → Delivered`, plus `Cancelled` with automatic stock restoration).
- **Security Controls:** Server-side input validation, bcrypt password hashing (`password_hash` / `password_verify`), native PDO prepared statements (`ATTR_EMULATE_PREPARES = false`), HTML output escaping (`htmlspecialchars`), CSRF tokens, and `HttpOnly` sessions.

---

## Running the Full PHP + Database Application Locally (XAMPP)

### Option 1: One-Click Launcher (Windows)
Run **`05_Backend_Application/START_LOCAL_SERVER.bat`**. It starts MariaDB, imports `06_Database/roots_and_leaves.sql`, launches PHP 8 on **`http://localhost:8000/index.php`**, and opens your browser.

### Option 2: Standard XAMPP Apache + phpMyAdmin
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy `05_Backend_Application/` to `C:\xampp\htdocs\roots_and_leaves\`.
3. Open `http://localhost/phpmyadmin` → **Import** → select `06_Database/roots_and_leaves.sql` → **Go**.
4. Visit `http://localhost/roots_and_leaves/index.php`.

### Demo Credentials (Fictional Data)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Customer** | `customer@demo.lk` | `Demo1234` |
| **Administrator** | `admin@demo.lk` | `Admin1234` |
