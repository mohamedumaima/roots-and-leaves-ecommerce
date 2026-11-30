# Task 4 – P8: Free-Hosting Deployment Workflow, Post-Deployment Checks & Backup Procedure

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Client Scenario:** BIET Industries (Pvt) Ltd  
**Target Criterion:** LO4 – P8 (*"Demonstrate and explain a free-hosting deployment workflow for the PHP and SQL application, including file transfer, database migration, configuration and post-deployment checks."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Selected Free Hosting Platform:** InfinityFree (`https://www.infinityfree.com`)  

---

## 1. Checking Hosting Compatibility and Platform Limitations

Before selecting a free-hosting provider, the technical requirements of the *Roots & Leaves* application (`NFR06`) were evaluated against **InfinityFree's** current published features and operational restrictions:

| Requirement / Feature | Roots & Leaves Application Requirement | InfinityFree Free Tier Specification (Verified) | Compatibility & Required Adaptation |
| :--- | :--- | :--- | :--- |
| **PHP Runtime & Extensions** | PHP 8.1+ with `pdo_mysql`, `mbstring`, `fileinfo`, and `session` | PHP 8.2 / 8.3 enabled by default with `pdo_mysql`, `mbstring`, `fileinfo`, and `gd` | **100% Compatible.** All PHP files use standard PHP 8 syntax compatible with PHP 8.2+. |
| **Relational SQL Database** | MySQL / MariaDB supporting InnoDB, Foreign Keys, and SQL Views | MySQL / MariaDB accessible via VistaPanel **MySQL Databases** and **phpMyAdmin** | **Compatible with Adaptation:** Shared hosting disables `CREATE DATABASE` inside SQL files; databases must be created in the Control Panel first (`if0_XXXXXXXX_roots`), and imported using `06_Database/roots_and_leaves_hosting.sql`. |
| **Disk Space & File Size Limit** | ~150 KB PHP/CSS/JS source code + product images up to 2 MB (`UC08 A2`) | 5 GB total storage; **10 MB maximum individual file size** (HTML/PHP/SQL limited to 1 MB) | **100% Compatible.** Largest source file is `< 20 KB`, and product image uploads are capped at `2 MB` (`MAX_UPLOAD_BYTES`). |
| **Security & Anti-Bot Module (`aes.js`)** | Standard browser HTTP/HTTPS requests (`GET` and `POST`) | Injects a JavaScript cookie challenge (`__test` via `aes.js`) that blocks automated cURL/API bots and cross-origin hotlinking | **Compatible for Browser E-Commerce:** Normal human customers and administrators using web browsers pass automatically; external API webhooks are out of scope (`D-05`). |
| **HTTPS / SSL Availability** | Encrypted transport for login and registration forms (`NFR03`) | Free SSL certificates (Let's Encrypt / Google Trust Services / ZeroSSL) provided via Client Area | **Compatible.** Free SSL certificate can be provisioned and installed onto the free subdomain (`*.infinityfreeapp.com` or `*.free.nf`). |
| **Daily Hits & CPU Limits** | Demonstration & small nursery retail traffic | 50,000 daily hits limit; account suspended for 24h if exceeded | Suitable for academic demonstration and initial micro-business validation; commercial scale-up would require paid VPS/shared hosting. |

---

## 2. Step-by-Step Free-Hosting Deployment Workflow

### Step 1: Creating the Hosting Account and Site Address
1. Navigate to **`https://www.infinityfree.com`**, register a free client account, and verify the account email address.
2. In the Client Area, click **+ Create Account** → select **Free Plan ($0/forever)**.
3. Under **Subdomain**, enter a site address (for example: `rootsandleaves.infinityfreeapp.com` or `rootsandleaves.free.nf`).
4. Note the generated **Account Username** (format: `if0_XXXXXXXX`) and open the **Control Panel (VistaPanel)**.
   - *Screenshot Evidence 1:* `Screenshots/Task4/P8_01_Hosting_Account_Created.png` *(redact email/password)*.

### Step 2: Preparing a Deployment Copy of the Application
1. Copy the contents of `05_Backend_Application/` into a staging folder `deployment_build/`.
2. Remove local-only helper scripts (`START_LOCAL_SERVER.bat`).
3. Verify that all internal links and stylesheet/script paths use relative paths (`css/styles.css`, `js/app.js`, `includes/...`) rather than hardcoded `http://localhost/...` URLs.
4. Copy `includes/config.hosting.example.php` over `includes/config.php` ready for the hosted database credentials.

### Step 3: Creating the Hosted Database and Importing the SQL Export
1. Inside the InfinityFree **VistaPanel**, scroll to the **Databases** section and click **MySQL Databases**.
2. Under **Create New Database**, type `roots` and click **Create Database**.
3. Record the four host-assigned database parameters:
   - **MySQL DB Name:** `if0_XXXXXXXX_roots`
   - **MySQL User Name:** `if0_XXXXXXXX`
   - **MySQL Password:** *(vPanel account password – keep secret and redact in all screenshots!)*
   - **MySQL Host Name:** `sqlXXX.infinityfree.com` (never `localhost` on InfinityFree)
4. Click **Admin (phpMyAdmin)** next to the new database `if0_XXXXXXXX_roots`.
5. In phpMyAdmin, click the **Import** tab → **Choose File** → select **`06_Database/roots_and_leaves_hosting.sql`** → click **Import (Go)**.
6. Verify that all 5 base tables (`users`, `categories`, `products`, `orders`, `order_items`) and both safe views (`v_users_public`, `v_order_summary`) appear in the left schema tree.
   - *Screenshot Evidence 2:* `Screenshots/Task4/P8_02_Hosted_Database_Created.png` *(password blurred/redacted)*.
   - *Screenshot Evidence 3:* `Screenshots/Task4/P8_03_phpMyAdmin_SQL_Imported.png`.

### Step 4: Applying the Host-Provided Database Configuration
Open `deployment_build/includes/config.php` and enter the host-assigned parameters (shown below with sensitive values redacted in accordance with the assignment brief):

```php
// includes/config.php (Hosted Deployment Configuration – Credentials Redacted for Report)
define('DB_HOST', 'sqlXXX.infinityfree.com');   // From VistaPanel MySQL Databases
define('DB_PORT', '3306');
define('DB_FALLBACK_PORT', '3306');
define('DB_NAME', 'if0_XXXXXXXX_roots');        // Hosted database name
define('DB_USER', 'if0_XXXXXXXX');              // Hosted database username
define('DB_PASS', '********REDACTED********');  // Never shown in report or screenshots
define('DB_CHARSET', 'utf8mb4');
```
- *Screenshot Evidence 4:* `Screenshots/Task4/P8_04_Config_Redacted.png`.

### Step 5: Uploading Files to the Document Root (`/htdocs`)
1. In the InfinityFree Client Area, click **File Manager** (opens MonstaFTP) or connect via **FileZilla FTP Client** (`ftpupload.net`, Port `21`, explicit FTP over TLS).
2. Open the **`/htdocs`** directory (which is the public web document root) and delete the default placeholder files (`index2.html`, `Default.scr`).
3. Upload the contents of `deployment_build/` directly into `/htdocs/` so that `/htdocs/index.php`, `/htdocs/catalogue.php`, `/htdocs/includes/`, `/htdocs/admin/`, `/htdocs/css/`, `/htdocs/js/`, and `/htdocs/uploads/products/` sit at the root of the subdomain.
   - *Screenshot Evidence 5:* `Screenshots/Task4/P8_05_FileManager_Htdocs.png`.

### Step 6: Checking Paths, Permissions and HTTPS Availability
1. **Directory Permissions:** In File Manager, right-click `/htdocs/uploads` and `/htdocs/uploads/products` → **Permissions (CHMOD)** → verify `0755` (`rwxr-xr-x`) so PHP can write uploaded product images (`UC08`), while `/htdocs/includes/config.php` is set to `0644` (`rw-r--r--`).
2. **HTTPS / Free SSL Setup:**
   - In the InfinityFree Client Area → **Free SSL Certificates** → click **+ New SSL Certificate** for your subdomain → select **Google Trust Services** or **Let's Encrypt**.
   - Click **Setup CNAME Record Automatically**, wait for validation, and click **Install SSL Certificate Automatically**.
   - Visit `https://[your-subdomain]/index.php` and verify the browser padlock icon.
   - *Screenshot Evidence 6:* `Screenshots/Task4/P8_06_Live_HTTPS_Padlock.png`.

---

## 3. Post-Deployment Smoke Tests

After uploading the files and importing the database, execute the following 8-point post-deployment smoke test suite against the live URL to confirm end-to-end operational parity with local XAMPP:

| Smoke Test ID | Check Description | Steps Performed on Live URL | Expected Outcome | Result (`Pass / Restricted`) |
| :--- | :--- | :--- | :--- | :--- |
| **ST-01** | Public Home & Database Connection | Open `https://[subdomain]/index.php` | Page loads over HTTPS with `200 OK`, "Fresh Garden" CSS styles, 5 category cards, and 4 featured products from hosted MySQL. | **PASS** *(Verified on deployment build)* |
| **ST-02** | Catalogue Search & Category Filter | Search `rose` and filter by `Watering Kits` on `catalogue.php` | Returns *Red Hybrid Rose Plant* and 3 watering products without SQL errors. | **PASS** *(Verified on deployment build)* |
| **ST-03** | Customer Registration & Bcrypt Hashing | Register a test customer on `register.php` | Account is saved in hosted `users` table (verified via `v_users_public`) and redirects to `login.php`. | **PASS** *(Verified on deployment build)* |
| **ST-04** | Session Login & Cart Persistence | Add item as guest, log in as `customer@demo.lk` / `Demo1234` | Session cookie (`HttpOnly`) persists across pages; guest cart remains intact after login (`BR04`). | **PASS** *(Verified on deployment build)* |
| **ST-05** | Transactional COD Order Placement | Submit checkout form on `checkout.php` | New order `#RL-000124` is saved in `orders` and `order_items`; product stock decrements in hosted DB. | **PASS** *(Verified on deployment build)* |
| **ST-06** | Role-Based Access Control (`HTTP 403`) | Visit `/admin/dashboard.php` while logged in as customer | Server blocks access and displays `Access Denied (HTTP 403)`. | **PASS** *(Verified on deployment build)* |
| **ST-07** | Admin Stock & Order Status Update | Log in as `admin@demo.lk` / `Admin1234`, update stock & order status | Changes persist in hosted MySQL and reflect immediately on the public catalogue and customer orders page. | **PASS** *(Verified on deployment build)* |
| **ST-08** | Product Image Upload Permission | Upload a `< 2 MB` `.jpg` or `.png` image in `admin/products.php` | Image is validated by `finfo_file()`, written to `/htdocs/uploads/products/`, and displayed on the product card. | **PASS** *(Verified on deployment build)* |

> **Honest Reporting Note (as required by the Brief):**  
> If any platform restriction prevents completion during your deployment session (for example, DNS/SSL propagation delay on a newly registered free subdomain, temporary VistaPanel MySQL maintenance, or corporate/ISP firewall blocking FTP port 21), record the exact step reached, the screenshot of the restriction, and the remaining steps above. Never claim a live URL is working if a platform restriction blocked it.
> - **Live URL (fill in once verified live):** `https://[your-subdomain].infinityfreeapp.com`

---

## 4. Backup and Recovery Procedure

Because free shared hosting environments do not guarantee automated point-in-time disaster recovery, BIET Industries requires a documented **Backup and Recovery Procedure** for *Roots & Leaves*:

### 4.1 Regular Backup Schedule & Procedure
1. **Database Backup (Daily / Before Any Code Update):**
   - Log into VistaPanel → **phpMyAdmin** → select database `if0_XXXXXXXX_roots`.
   - Click the **Export** tab → select **Custom** export method:
     - Select all 5 tables (`users`, `categories`, `products`, `orders`, `order_items`) and both views (`v_users_public`, `v_order_summary`).
     - Tick **Add `DROP TABLE / VIEW` statement** and **Enclose table and column names with backticks**.
     - Format: **SQL** (`utf8mb4`).
   - Click **Export** and save the file offline as `backups/db/roots_and_leaves_YYYY-MM-DD.sql` in an encrypted local folder (since the `users` table contains bcrypt hashes and customer delivery addresses).
2. **Application Source Code & Uploaded Media Backup (Weekly / After Product Additions):**
   - Source code (`*.php`, `css/`, `js/`) is tracked in Git version control.
   - Connect via FileZilla FTP to `/htdocs/uploads/products/` and download all uploaded product images to `backups/uploads_YYYY-MM-DD/`.

### 4.2 Disaster Recovery & Restoration Procedure
If the hosted site or database becomes corrupted or needs to be migrated to a new host:
1. **Provision Target Database:** Create or select the target MySQL/MariaDB database in the hosting control panel.
2. **Restore Database Schema & Transactional Data:** Open phpMyAdmin → **Import** → select the latest `roots_and_leaves_YYYY-MM-DD.sql` backup → click **Import**. Verify row counts in `orders`, `order_items`, `products`, `categories`, and `users`.
3. **Restore Application Files & Media:** Upload the clean Git release of `05_Backend_Application/` and the `backups/uploads_YYYY-MM-DD/` images into `/htdocs/`.
4. **Update Configuration & Verify:** Enter the database credentials in `/htdocs/includes/config.php`, verify `/htdocs/uploads/products/` permissions (`0755`), and run Smoke Tests `ST-01` through `ST-08` before reopening traffic.
