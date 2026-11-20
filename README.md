# Roots & Leaves – Nursery & Agro Equipment E-Commerce Website

A responsive e-commerce web application for a planting nursery and agricultural equipment store, built with **HTML5, CSS3, Tailwind CSS, JavaScript, PHP 8 (PDO), and MariaDB/MySQL (InnoDB)**.

---

## Live Storefront (GitHub Pages)

- **Storefront Home:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/
- **Product Catalogue:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/catalogue.html
- **Customer Registration:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/register.html
- **Tailwind CSS Catalogue:** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/04_Tailwind_Prototype/catalogue.html

---

## Repository Structure

```text
├── index.html                     # Redirects directly to the live storefront
├── 03_Frontend_Prototype/         # Responsive HTML5, Custom CSS & JS storefront with real product photography
├── 04_Tailwind_Prototype/         # Equivalent Tailwind CSS catalogue & registration pages
├── 05_Backend_Application/        # Full PHP 8 + PDO server-side shop & admin portal (23 PHP files)
└── 06_Database/                   # 3NF relational SQL schema & seed scripts (local & shared hosting)
```

---

## Running the Full PHP + Database Application Locally (XAMPP)

### Option 1: One-Click Launcher (Windows)
Run **`05_Backend_Application/START_LOCAL_SERVER.bat`**. It starts MariaDB, imports `06_Database/roots_and_leaves.sql`, starts PHP 8 on **`http://localhost:8000/index.php`**, and opens your browser.

### Option 2: Standard XAMPP Apache + phpMyAdmin
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy `05_Backend_Application/` to `C:\xampp\htdocs\roots_and_leaves\`.
3. Open `http://localhost/phpmyadmin` → **Import** → select `06_Database/roots_and_leaves.sql` → **Go**.
4. Open `http://localhost/roots_and_leaves/index.php`.

### Demo Accounts (Fictional Data)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Customer** | `customer@demo.lk` | `Demo1234` |
| **Administrator** | `admin@demo.lk` | `Admin1234` |
