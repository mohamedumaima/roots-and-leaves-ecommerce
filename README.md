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
├── Roots_and_Leaves_Unit09_Final_Academic_Report_col62825 with code screenhsots.docx
│                                          # Final Integrated Academic Report (P1–P8, M1–M3, D1–D2 + Front Sheet)
├── Assignment_Front_Sheet_Unit09.docx     # Official ATHE / BIET Unit 09 Assignment Front Sheet
├── index.html                             # Redirects GitHub Pages root to 03_Frontend_Prototype/index.html
├── README.md                              # Project documentation, criteria index & local XAMPP setup guide
│
├── 01_Documentation/                      # Written Markdown Specifications & Task Reports
│   ├── FINAL_COMPLETE_SUBMISSION_REPORT.md
│   ├── Task1_Requirements_and_Design/     # P1 Use Cases (UC01–UC10), P3 Figma Guide, M1 Storyboards & Traceability
│   ├── Task2_Frontend/                    # P4 Frontend Documentation, M2 Video Script, M3 CSS vs. Tailwind Comparison
│   ├── Task3_Backend_and_D1/              # P5 3NF Data Dictionary, P6 Backend & Install Guide, D1 Tech Justification
│   └── Task4_Testing_Deployment_D2/       # P7 Test Report & Defect Log, P8 Free-Hosting Workflow, D2 Usability Report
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
└── 07_Testing_and_Evidence/               # Task 2, 3 & 4 Testing, Video & Usability Evidence (LO2–LO4)
    ├── Screenshots/                       # Task2 (P4, M2, M3), Task3 (P6), Task4 (P7 TC01–48/Defects/Retests, P8)
    ├── Usability_Study/                   # D2 Anonymised Usability Participant Worksheet & Consent Log
    └── Videos/                            # M2 Registration Validation (.mp4) & P6 Functional Demo (.mp4)
```

---

## Assessment Criteria Traceability Index

| LO | Criterion | Deliverable Location in Repository |
| :---: | :---: | :--- |
| **LO1** | **P1** | `01_Documentation/Task1_Requirements_and_Design/P1_Use_Case_Specifications.md` |
| **LO1** | **P2** | `02_Design_Assets/Wireframes_Handmade/` |
| **LO1** | **P3** | `02_Design_Assets/Figma_Exports/` & `FIGMA_LINK.txt` |
| **LO1** | **M1** | `01_Documentation/Task1_Requirements_and_Design/M1_Storyboards_and_Traceability.md` & `02_Design_Assets/Storyboards/` |
| **LO2** | **P4** | `03_Frontend_Prototype/` & `01_Documentation/Task2_Frontend/P4_Frontend_Documentation.md` |
| **LO2** | **M2** | `07_Testing_and_Evidence/Videos/Task 2 Registration demonstration video.mp4` & `03_Frontend_Prototype/js/register.js` |
| **LO2** | **M3** | `04_Tailwind_Prototype/` & `01_Documentation/Task2_Frontend/M3_CSS_vs_Tailwind_Comparison.md` |
| **LO3** | **P5** | `06_Database/ER_Diagram.png`, `06_Database/roots_and_leaves.sql` & `01_Documentation/Task3_Backend_and_D1/P5_Database_Design_and_Data_Dictionary.md` |
| **LO3** | **P6** | `05_Backend_Application/` & `07_Testing_and_Evidence/Videos/Task 3 Demonstration video.mp4` |
| **LO3** | **D1** | `01_Documentation/Task3_Backend_and_D1/D1_Technology_Justification_Report.md` |
| **LO4** | **P7** | `01_Documentation/Task4_Testing_Deployment_D2/P7_Test_Plan_Report_and_Defect_Log.md` & `07_Testing_and_Evidence/Screenshots/Task4/` |
| **LO4** | **P8** | `01_Documentation/Task4_Testing_Deployment_D2/P8_Free_Hosting_Deployment_Workflow.md` & `05_Backend_Application/includes/config.hosting.example.php` |
| **LO4** | **D2** | `01_Documentation/Task4_Testing_Deployment_D2/D2_Usability_Testing_and_Critical_Evaluation.md` & `07_Testing_and_Evidence/Usability_Study/` |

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
