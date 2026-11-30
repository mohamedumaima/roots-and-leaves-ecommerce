# Task 3 – D1: Technical Justification of Selected Development Tools and Technologies

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Client Scenario:** BIET Industries (Pvt) Ltd  
**Target Criterion:** LO3 – D1 (*"Justify the selection of development tools and technologies in a concise one-to-two-page technical report, evaluating their suitability, limitations and relevant alternatives against the project requirements."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  

---

## 1. Executive Summary & Architectural Context

BIET Industries (Pvt) Ltd was commissioned to transition a small nursery and agro-equipment retailer (*Roots & Leaves*) from manual telephone/ledger enquiry handling to a database-driven Cash on Delivery (COD) e-commerce application (`UC01–UC10`). The agreed architecture pairs a **semantic HTML5, CSS3 (plus Tailwind CSS evaluation), and Vanilla JavaScript (ES6+)** client layer with a **PHP 8 (PDO)** server layer and a **MySQL-compatible MariaDB (InnoDB)** relational database, developed locally on **XAMPP** and targeted for **free shared hosting** (such as InfinityFree). This report evaluates the suitability, limitations, and trade-offs of each choice against the client's operational requirements.

---

## 2. Evaluation Against the Seven Project Dimensions

### 2.1 Required Functionality
- **HTML5 & CSS3:** The store requires accessible product cards (`UC03`), detailed plant care specifications (`UC04`), quantity selectors (`UC05`), structured registration/checkout forms (`UC01`, `UC06`), and tabular administrator views (`UC08–UC10`). Native HTML5 elements (`<main>`, `<nav>`, `<article>`, `<fieldset>`, `<input type="email|tel|number">`) and ARIA attributes (`aria-invalid`, `aria-live`, `role="alert"`) satisfy inclusive interface requirements (`LO1 / NFR02`) without heavy client bundles. Custom CSS3 Grid (`repeat(3, 1fr)` collapsing at `900px` and `600px`) and CSS Custom Properties (`--primary: #2F5D3A`) deliver the high-contrast (~7:1) "Fresh Garden" palette across desktop and 360px mobile viewports (`NFR01`).
- **JavaScript (ES6+):** Provides instant client-side registration feedback (`register.js`), live password rule checklists (`BR12`), and interactive prototype filtering (`catalogue.js`) without page reloads (`LO2`).
- **PHP 8 & MySQL-Compatible MariaDB (InnoDB):** Fulfils all server-side persistence requirements: account registration (`UC01`), role-separated authentication (`UC02`), parameterised keyword/category search (`UC03`), session-backed guest-to-customer shopping carts (`BR04`, `UC05`), transactional COD order submission with automatic stock deduction (`UC06`, `BR08`), and admin inventory/status workflows (`UC08–UC10`, `BR09–BR11`).

### 2.2 Compatibility Between Application Layers
The **XAMPP / LAMP stack (Apache + PHP + MariaDB/MySQL + HTML/CSS/JS)** exhibits seamless cross-layer integration:
1. **PHP ↔ HTML/CSS/JS:** PHP executes natively inside `.php` templates, outputting standard HTML5 with escaped database values (`htmlspecialchars()`) directly into the browser DOM. Unlike decoupled Single-Page Applications (SPAs), there is no need to maintain a separate REST/GraphQL JSON serialization layer, CORS policy, or duplicate client/server routing table for 15 screens.
2. **PHP ↔ MariaDB via PDO:** PHP's built-in **PHP Data Objects (PDO)** extension (`pdo_mysql`) communicates directly with MariaDB/MySQL over TCP (`127.0.0.1:3306/3307`) using native `utf8mb4` character encoding, ensuring Sri Lankan Rupee prices (`DECIMAL(10,2)`), plant icons, and relational associative arrays map cleanly into PHP types.

### 2.3 Development and Maintenance Effort
For a single Junior Software Developer working within a three-week delivery window, development velocity and long-term maintainability by a small retail client are paramount:
- **Zero Build-Step Overhead in Production:** As demonstrated in the Task 2 Experiment (`M3`), while **Tailwind CSS** accelerates one-off layout prototyping via utility classes, repeating 45+ utility tokens across every product card inflates HTML size by ~1.9–2.1× unless paired with a Node.js build pipeline and component compiler. By contrast, our 176-line centralised `styles.css` stylesheet uses semantic classes (`.product-card`, `.btn`, `.badge-low`) and `:root` variables, allowing global branding adjustments in 2 lines with zero compilation dependencies.
- **Modular PHP Partials:** Centralising `includes/header.php`, `includes/admin_header.php`, `includes/db.php`, and `includes/functions.php` ensures navigation changes, CSRF checks, or delivery fee updates (`DELIVERY_FEE_LKR = 350.00`) are maintained in one file.

### 2.4 Security Responsibilities
A critical architectural principle enforced in this project is that **client-side JavaScript validation is a usability enhancement, never a security boundary** (because users can disable JavaScript or craft raw HTTP `POST` requests):
- **Authentication & Cryptography:** PHP's native `password_hash($pw, PASSWORD_BCRYPT)` and `password_verify()` apply salted adaptive hashing (`FR03`), while `session_regenerate_id(true)` on login prevents session fixation (`NFR03`).
- **Injection & XSS Mitigation:** Setting `PDO::ATTR_EMULATE_PREPARES => false` ensures the database engine compiles SQL structure separately from user parameters, neutralising SQL injection in keyword searches and login forms. Output escaping via `e()` prevents stored/reflected XSS, and cryptographic `csrf_token` verification protects all cart, checkout, and admin mutations.
- **Authorisation & Data Isolation:** `require_admin()` enforces server-side role checks (`HTTP 403` for customers accessing `/admin/*`), while customer order queries enforce `WHERE order_id = ? AND user_id = ?` (`BR15`), preventing Insecure Direct Object Reference (IDOR) attacks.

### 2.5 Hosting Suitability
Task 4 (`P8`) explicitly requires deploying the application to a **free hosting service** such as **InfinityFree**.
- Free shared web hosts universally support **PHP 8.x and MySQL/MariaDB via phpMyAdmin and FTP/File Manager**, whereas they **do not provide persistent Node.js processes, Python/WSGI workers, Docker containers, or SSH shell access**.
- Because our application relies purely on standard PHP 8 + PDO, static CSS/JS assets, and a standard `.sql` schema export (`roots_and_leaves_hosting.sql`), it transfers directly into `/htdocs` on any shared cPanel/VistaPanel host without build servers or background daemons.

### 2.6 Cost and Project Constraints
The client currently processes orders manually and has constrained capital; online payment gateways, courier APIs, and paid cloud VMs are outside the agreed scope. Every selected tool—**XAMPP, PHP, MariaDB, HTML/CSS/JS, VS Code, Git, and Figma (Starter)**—is **100% free and open-source / free-tier**, incurring **LKR 0** in licensing or runtime infrastructure costs while meeting all functional requirements.

---

## 3. Evaluation of Relevant Alternatives and Trade-Offs

| Layer | Selected Technology | Alternative Considered | Why the Selected Technology Won & Key Trade-Offs |
| :--- | :--- | :--- | :--- |
| **Server-Side Runtime** | **PHP 8 (Native + PDO)** | **Node.js (Express)** or **Python (Django / Flask)** | *Alternative advantage:* Node.js shares JavaScript across front/back end; Django offers an automatic admin panel and ORM. *Why PHP won:* Free shared hosts (InfinityFree) do not run persistent Node/Python servers; PHP runs out-of-the-box on 100% of free shared hosts with zero cold-start or process-manager overhead. *Limitation of PHP:* Without a full framework (e.g., Laravel), routing, CSRF, and validation must be structured carefully by the developer (mitigated via `includes/functions.php`). |
| **Database Engine** | **MySQL-Compatible MariaDB (InnoDB)** | **MongoDB (NoSQL)** or **SQLite** | *Alternative advantage:* MongoDB stores flexible JSON documents; SQLite requires zero server configuration (single file). *Why MariaDB/MySQL won:* E-commerce orders require strict **ACID transactions (`SELECT ... FOR UPDATE`)** to prevent two shoppers buying the last plant (`BR07/BR08`), and **relational Foreign Keys (`ON DELETE RESTRICT`)** to stop admins deleting products referenced in historical orders (`BR10`) or categories containing products (`BR11`). SQLite locks the entire database file on writes and is unsupported on InfinityFree's shared cluster; MongoDB lacks native multi-table FK constraints and free shared PHP hosting support. |
| **Client-Side Architecture** | **Server-Rendered MPA + Vanilla JS** | **React / Vue.js SPA** | *Alternative advantage:* SPAs provide fluid client-side transitions for complex dashboards. *Why MPA + Vanilla JS won:* A 12–30 product nursery shop has simple request/response flows; a React SPA would require a separate REST API, duplicate state validation, and a Node build pipeline without adding business value for a COD catalogue. *Trade-off:* Full page loads on catalogue filter changes in PHP (mitigated by fast indexed MariaDB queries under 10 ms). |
| **Styling Approach** | **Custom CSS3 Variables (`styles.css`)** *(with Tailwind compared in Task 2)* | **Tailwind CSS (CDN or CLI)** or **Bootstrap 5** | *Alternative advantage:* Tailwind speeds up initial layout assembly; Bootstrap supplies pre-built components. *Why Custom CSS won for Task 3:* Keeps HTML templates concise and readable inside PHP loops, avoids a 300+ KB Play CDN runtime script on rural Sri Lankan mobile connections, and centralises the client's custom "Fresh Garden" brand tokens in a 12.5 KB cached stylesheet. |
