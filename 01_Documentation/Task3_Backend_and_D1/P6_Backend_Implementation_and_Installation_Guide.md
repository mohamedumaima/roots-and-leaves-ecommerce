# Task 3 – P6: Server-Side Web Application Implementation & Local Installation Guide

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Client Scenario:** BIET Industries (Pvt) Ltd  
**Target Criterion:** LO3 – P6 (*"Develop and demonstrate the primary customer and administrator functions using PHP and the database, showing persistent data changes in a recorded application walkthrough."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Application Folder:** `05_Backend_Application/`  
**Database Scripts:** `06_Database/roots_and_leaves.sql` (local) / `06_Database/roots_and_leaves_hosting.sql` (shared hosting)  

---

## 1. Architecture & File Inventory (`05_Backend_Application/`)

The server-side application follows a clean, modular PHP architecture separating configuration, database connectivity, security helpers, layout partials, public/customer controllers, and administrator controllers:

```text
05_Backend_Application/
├── includes/
│   ├── config.php                  # DB settings (port 3306 / fallback 3307), LKR 350 delivery fee, upload rules
│   ├── config.hosting.example.php  # Redacted template for Task 4 (P8) InfinityFree deployment
│   ├── db.php                      # PDO singleton with ATTR_EMULATE_PREPARES = false
│   ├── functions.php               # Session security, CSRF tokens, e() XSS escaping, RBAC guards, BR09/12/14 rules
│   ├── header.php & footer.php     # Shared customer layout, dynamic nav, cart badge, flash messages
│   └── admin_header.php & admin_footer.php # Shared admin layout with require_admin() guard
├── css/
│   └── styles.css                  # "Fresh Garden" responsive stylesheet (desktop, tablet, mobile)
├── js/
│   └── app.js                      # Progressive enhancement (mobile menu, password rules, confirm prompts)
├── uploads/products/               # Destination for validated admin product images (JPG/PNG/WebP <= 2 MB)
├── index.php                       # Home page: dynamic categories & featured active products (UC03)
├── catalogue.php                   # Parameterised keyword search, category & in-stock filtering (UC03)
├── product.php                     # Product details, live stock count, graceful fallbacks (UC04)
├── register.php                    # Server-side registration validation, duplicate email check, bcrypt hash (UC01)
├── login.php                       # Authentication with password_verify() & session regeneration (UC02)
├── logout.php                      # Session destruction & redirect (UC02)
├── cart.php                        # Session cart add/update/remove, live DB stock verification (UC05)
├── checkout.php                    # Authenticated COD checkout with ACID database transaction (UC06)
├── order-confirmation.php          # Order confirmation receipt with generated #RL-000xxx reference (UC06)
├── orders.php                      # Customer's own order history list (UC07, BR15)
├── order-details.php               # Single order breakdown restricted to owner user_id (UC07, BR15)
└── admin/
    ├── dashboard.php               # Store KPIs, low-stock alerts (<=5), latest orders (FR22, UC08, UC10)
    ├── products.php                # Product CRUD, inline stock update, image upload, BR10 inactive guard (UC08)
    ├── categories.php              # Category add/rename/delete with BR11 product-count guard (UC09)
    └── orders.php                  # Order inspection, status filter, BR09 transitions, BR08 cancel restock (UC10)
```

---

## 2. Mapping of Requirements & Security Controls to PHP Implementation

| Requirement / Rule | Server-Side Implementation Detail | File & Function |
| :--- | :--- | :--- |
| **Server-Side Registration Validation (`UC01`, `FR01`, `FR02`, `BR12`, `BR13`)** | Independently validates full name (`2–100` chars, letters/spaces/punctuation), email format (`filter_var(..., FILTER_VALIDATE_EMAIL)`), duplicate email (`SELECT user_id FROM users WHERE LOWER(email) = LOWER(?)`), 10-digit Sri Lankan phone (`/^0\d{9}$/`), password policy (`validate_password_rules()`), and confirmation match. | `register.php`, `includes/functions.php` |
| **Password Hashing (`FR03`, `NFR03`)** | Passwords are never stored in plain text. Registration computes a 60-character bcrypt hash (`password_hash($password, PASSWORD_BCRYPT)`), and login verifies credentials via `password_verify()`. | `register.php`, `login.php` |
| **Session Security & Role-Based Access Control (`UC02`, `FR04–FR06`, `BR02`, `BR03`)** | Sessions use `HttpOnly` and `SameSite=Lax` cookies. Upon login, `session_regenerate_id(true)` prevents session fixation while preserving `$_SESSION['rl_cart']` (`BR04`). `require_admin()` blocks guests (redirect to login) and returns **HTTP 403 Forbidden** if a logged-in customer attempts to open any `/admin/*` URL. | `includes/functions.php`, `login.php`, `includes/admin_header.php` |
| **SQL Injection Prevention (`NFR03`, `UC03 A3`)** | All database queries use PDO prepared statements with native bound parameters (`PDO::ATTR_EMULATE_PREPARES => false`). Keyword searches also escape SQL `LIKE` wildcards (`%`, `_`). | `includes/db.php`, `catalogue.php`, all PHP files |
| **Cross-Site Scripting (XSS) & CSRF Protection (`NFR03`)** | All dynamic output is escaped via `e()` (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`). Every state-changing `POST` form includes a cryptographic `csrf_token` verified with `hash_equals()`. | `includes/functions.php`, all templates |
| **Transactional COD Order Placement & Stock Locking (`UC06`, `FR13–FR15`, `BR05–BR08`)** | `checkout.php` opens `$pdo->beginTransaction()`, locks each cart product row with `SELECT ... FOR UPDATE`, re-verifies active status and live `stock_qty`, recalculates `subtotal + 350.00 = grand_total` on the server, inserts `orders` and `order_items`, decrements `products.stock_qty`, and commits atomically. | `checkout.php` |
| **Customer Order Isolation (`UC07`, `FR16`, `BR15`)** | `orders.php` and `order-details.php` query `WHERE order_id = ? AND user_id = ?` using the session's `user_id`. Modifying `?id=` in the URL to another customer's order returns HTTP 404 *"Order not found"*. | `orders.php`, `order-details.php` |
| **Admin Product & Category Referential Guards (`UC08`, `UC09`, `BR10`, `BR11`)** | `admin/products.php` checks `COUNT(*) FROM order_items WHERE product_id = ?`; ordered products cannot be deleted and are instead toggled to `Inactive` (`is_active = 0`). `admin/categories.php` blocks deleting categories where `product_count > 0`. Both are backed by `ON DELETE RESTRICT` foreign keys. | `admin/products.php`, `admin/categories.php` |
| **Order Status Workflow & Cancel Stock Restoration (`UC10`, `BR08`, `BR09`)** | `can_transition_order()` enforces `Pending → Processing → Dispatched → Delivered`, allowing `Cancelled` only from `Pending` or `Processing`. When cancelled, a transaction adds each ordered item's `quantity` back to `products.stock_qty`. | `admin/orders.php`, `includes/functions.php` |

---

## 3. Local Installation & Configuration Instructions (XAMPP on Windows)

### Step 1: Verify XAMPP Environment
This project was developed and verified against the local XAMPP installation at `C:\xampp\`:
- **Web Server:** Apache 2.4
- **PHP Runtime:** PHP 8.5.12 (compatible with PHP 8.1 / 8.2 / 8.3 / 8.5; `pdo_mysql`, `mbstring`, and `fileinfo` enabled)
- **Database Server:** MariaDB 10.11.16 (MySQL-compatible InnoDB engine)

> **Important Note on Windows Port 3306 (`MySQL84` Service):**  
> If a standalone Windows service named `MySQL84` is already running in the background on port `3306`, XAMPP's MariaDB cannot bind to port `3306` unless `MySQL84` is stopped or XAMPP MariaDB uses port `3307`.  
> - **Option A (Recommended – frees port 3306 for XAMPP):** Open PowerShell or Command Prompt **as Administrator** and run:
>   ```powershell
>   Stop-Service MySQL84
>   ```
>   Then click **Start** next to **Apache** and **MySQL** in the XAMPP Control Panel.
> - **Option B (Run XAMPP MariaDB on port 3307 without Administrator rights):** In XAMPP Control Panel → MySQL **Config (`my.ini`)**, change `port=3306` to `port=3307` and click **Start**. Because `includes/db.php` automatically checks both port `3306` and fallback port `3307`, the Roots & Leaves PHP application connects automatically without any code edit.

### Step 2: Copy the Application Folder to `htdocs`
Copy the contents of `05_Backend_Application/` into `C:\xampp\htdocs\roots_and_leaves\`:
```powershell
Copy-Item -Path "C:\Users\umaim\OneDrive\Desktop\web assignment\05_Backend_Application" -Destination "C:\xampp\htdocs\roots_and_leaves" -Recurse -Force
```
*(Alternatively, you can run PHP's built-in development server directly from the workspace folder: `C:\xampp\php\php.exe -S localhost:8000 -t "05_Backend_Application"`.)*

### Step 3: Import the SQL Database (`roots_and_leaves.sql`)
1. Open **`http://localhost/phpmyadmin`** in your browser.
2. Click the **Import** tab in the top toolbar.
3. Click **Choose File** and select:  
   `06_Database/roots_and_leaves.sql`
4. Scroll down and click **Import (Go)**.
   - The script automatically creates the `roots_and_leaves` database, the 5 tables (`users`, `categories`, `products`, `orders`, `order_items`), the 2 safe persistence views (`v_users_public`, `v_order_summary`), and the fictional demonstration data.
   - *(CLI alternative:* `Get-Content "06_Database\roots_and_leaves.sql" -Raw | C:\xampp\mysql\bin\mysql.exe -u root`)*

### Step 4: Verify Database Connection Settings
Open `includes/config.php`. By default it is pre-configured for local XAMPP (`DB_HOST = 127.0.0.1`, `DB_NAME = roots_and_leaves`, `DB_USER = root`, `DB_PASS = ''`). No changes are needed for a standard XAMPP installation.

### Step 5: Open and Test the Application
Visit **`http://localhost/roots_and_leaves/`** (or `http://localhost:8000/` if using `php -S`).

| Role | Demo Email | Demo Password | Purpose |
| :--- | :--- | :--- | :--- |
| **Customer 1** | `customer@demo.lk` | `Demo1234` | Nimal Perera – has order `#RL-000123` (`Pending`) |
| **Customer 2** | `kamal@demo.lk` | `Demo1234` | Kamal Silva – has order `#RL-000122` (`Processing`) |
| **Customer 3** | `sunethra@demo.lk` | `Demo1234` | Sunethra Bandara – has order `#RL-000121` (`Delivered`) |
| **Administrator** | `admin@demo.lk` | `Admin1234` | Access to `/admin/dashboard.php`, products, categories & orders |
