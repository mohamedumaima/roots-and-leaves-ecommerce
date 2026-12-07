# Roots & Leaves – Nursery & Agro Equipment E-Commerce Website

**Unit Number and Title:** Unit 09 – Web Design and Development  
**Assignment Title:** Design, Develop, Test and Deploy a Nursery and Agro Equipment E-commerce Website  
**Student Name:** Mohamed Lafeer Umaima (`M L Umaima`)  
**Student Registration ID:** `col62825`  
**Academic Year:** 2025/26  

A responsive, database-driven e-commerce web application for a commercial planting nursery and agricultural equipment store, built with **HTML5, CSS3, Tailwind CSS, JavaScript (ES6+), PHP 8 (PDO), and MariaDB/MySQL (3NF InnoDB)**.

---

## Live Links & Interactive Prototypes

- **Live Deployed PHP + MySQL Application (Task 4 – P8, InfinityFree):** https://rootsandleaves.infinityfree.me/
- **Live Client-Side Prototype (Task 2 – P4, GitHub Pages):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/
  - **Product Catalogue (Custom CSS):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/catalogue.html
  - **Customer Registration (Custom CSS + JS Validation):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/03_Frontend_Prototype/register.html
  - **Tailwind CSS Product Catalogue (Task 2 – M3):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/04_Tailwind_Prototype/catalogue.html
  - **Tailwind CSS Customer Registration (Task 2 – M3):** https://mohamedumaima.github.io/roots-and-leaves-ecommerce/04_Tailwind_Prototype/register.html
- **Interactive Figma UI Prototype (Task 1 – P3):** https://www.figma.com/design/IJjl3ZpyoGE3fUua71priv/Roots---Leaves---E-Commerce-UI-Prototype?node-id=2-2&t=fjEgLwYVngot1dAB-1
- **Demonstration Videos (Task 2 – M2 & Task 3 – P6):** Included in `07_Testing_and_Evidence/Videos/` and backed up on Google Drive: https://drive.google.com/drive/folders/1dD0sCvsaXn1aebZMLMi9zWa5cIHLbNrW?usp=sharing

---

## Complete Integrated Project & Submission Structure

```text
roots-and-leaves-ecommerce/
├── Roots_and_Leaves_Unit09_Final_Academic_Report_M L Umaima_col62825.docx
│                                          # Final Integrated Academic Report (Front Sheet + P1–P8, M1–M3, D1–D2)
├── index.html                             # Redirects GitHub Pages root to 03_Frontend_Prototype/index.html
├── README.md                              # Project documentation, criteria index & local XAMPP setup guide
│
├── .github/workflows/                     # Automated InfinityFree FTP Deployment Workflow (Task 4 – P8)
│   └── deploy-infinityfree.yml
│
├── 02_Design_Assets/                      # Task 1 User Experience & Interface Design Evidence (LO1)
│   ├── Wireframes_Handmade/               # P2 Scanned hand-drawn paper wireframes (Desktop & Mobile)
│   ├── Figma_Exports/                     # P3 17 exported high-fidelity Figma PNG screens + Canvas Overview + Link
│   └── Storyboards/                       # M1 Annotated Storyboards (SB01–SB04.png)
│
├── 03_Frontend_Prototype/                 # Task 2 Responsive HTML5, Custom CSS3 & JavaScript Prototype (LO2: P4, M2)
│   ├── css/styles.css                     # Custom "Fresh Garden" design tokens & responsive media queries
│   ├── js/                                # data.js, main.js, catalogue.js, register.js (zero-persistence validation)
│   ├── images/                            # Product photography & brand logo
│   └── 13 HTML5 pages                     # index, catalogue, product, register, login, cart, checkout, orders, admin-*
│
├── 04_Tailwind_Prototype/                 # Task 2 Tailwind CSS Equivalent Interfaces (LO2: M3)
│   ├── catalogue.html                     # Tailwind CSS Product Catalogue
│   ├── register.html                      # Tailwind CSS Customer Registration
│   └── js/                                # catalogue.js, register.js
│
├── 05_Backend_Application/                # Task 3 Server-Side PHP 8 + PDO Web Application (LO3: P6)
│   ├── START_LOCAL_SERVER.bat             # One-click local XAMPP MariaDB + PHP 8 launcher
│   ├── includes/                          # config.php, config.hosting.example.php (redacted), db.php, functions.php
│   ├── admin/                             # Role-protected Admin Portal (dashboard, products, categories, orders)
│   ├── css/styles.css & js/app.js         # Production stylesheet & client helper script
│   └── 11 Customer PHP pages              # index, catalogue, product, register, login, logout, cart, checkout, orders
│
├── 06_Database/                           # Task 3 Relational SQL Database & ER Diagram (LO3: P5)
│   ├── ER_Diagram.png & ER_Diagram.svg    # 3NF Crow's Foot Entity-Relationship Diagram
│   ├── roots_and_leaves.sql               # Local XAMPP MariaDB/MySQL schema, seed data & safe views
│   └── roots_and_leaves_hosting.sql       # Shared-hosting SQL export (InfinityFree compatible)
│
└── 07_Testing_and_Evidence/               # Task 2, 3 & 4 Testing, Video & Deployment Evidence (LO2–LO4)
    ├── Screenshots/                       # Task2 (P4, M2, M3), Task3 (P6), Task4 (P7 TC01–48/Defects/Retests, P8)
    └── Videos/                            # M2 Registration Validation (.mp4) & P6 Functional Demo (.mp4)
```

---

## Assessment Criteria Traceability Index

| LO | Criterion | Deliverable Location in Repository |
| :---: | :---: | :--- |
| **LO1** | **P1** | `Roots_and_Leaves_Unit09_Final_Academic_Report_M L Umaima_col62825.docx` (Task 1 – Use Case Specifications UC01–UC10) |
| **LO1** | **P2** | `02_Design_Assets/Wireframes_Handmade/` & Final Academic Report (Task 1 – P2) |
| **LO1** | **P3** | `02_Design_Assets/Figma_Exports/` & `FIGMA_LINK.txt` |
| **LO1** | **M1** | `02_Design_Assets/Storyboards/` & Final Academic Report (Task 1 – M1 Storyboards & Traceability) |
| **LO2** | **P4** | `03_Frontend_Prototype/` & Final Academic Report (Task 2 – P4) |
| **LO2** | **M2** | `07_Testing_and_Evidence/Videos/Task2_Registration_Validation.mp4` & `03_Frontend_Prototype/js/register.js` |
| **LO2** | **M3** | `04_Tailwind_Prototype/` & Final Academic Report (Task 2 – M3 Custom CSS vs. Tailwind Comparison) |
| **LO3** | **P5** | `06_Database/ER_Diagram.png`, `06_Database/roots_and_leaves.sql` & Final Academic Report (Task 3 – P5) |
| **LO3** | **P6** | `05_Backend_Application/` & `07_Testing_and_Evidence/Videos/Task3_Functional_Demo.mp4` |
| **LO3** | **D1** | `Roots_and_Leaves_Unit09_Final_Academic_Report_M L Umaima_col62825.docx` (Task 3 – D1 Technology Justification) |
| **LO4** | **P7** | `07_Testing_and_Evidence/Screenshots/Task4/` & Final Academic Report (Task 4 – P7 Test Report & Defect Log) |
| **LO4** | **P8** | `.github/workflows/deploy-infinityfree.yml`, `05_Backend_Application/includes/config.hosting.example.php` & Final Academic Report (Task 4 – P8) |
| **LO4** | **D2** | `Roots_and_Leaves_Unit09_Final_Academic_Report_M L Umaima_col62825.docx` (Task 4 – D2 Usability Evaluation & Appendix A) |

---

## Running the Full PHP + Database Application Locally (XAMPP)

### Option 1: One-Click Launcher (Windows)
Run **`05_Backend_Application/START_LOCAL_SERVER.bat`**. It starts MariaDB, imports `06_Database/roots_and_leaves.sql`, starts PHP 8 on **`http://localhost:8000/index.php`**, and opens your browser.

### Option 2: Standard XAMPP Apache + phpMyAdmin
1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy `05_Backend_Application/` to `C:\xampp\htdocs\roots_and_leaves\`.
3. Open `http://localhost/phpmyadmin` → **Import** → select `06_Database/roots_and_leaves.sql` → **Go**.
4. Open `http://localhost/roots_and_leaves/index.php`.

### Demo Accounts (Fictional Demonstration Data)
| Role | Email | Password |
| :--- | :--- | :--- |
| **Customer** | `customer@demo.lk` | `Demo1234` |
| **Administrator** | `admin@demo.lk` | `Admin1234` |
