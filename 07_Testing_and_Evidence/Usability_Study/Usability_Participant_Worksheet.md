# Roots & Leaves – Formative Usability Study Participant Worksheet (Task 4 – D2)

**Researcher:** M L Umaima (Student ID: `col62825`)  
**Unit:** Unit 09 – Web Design and Development  
**Note on Ethics & Anonymity:** In accordance with the assignment brief, **never write a participant's real name, email, or phone number** on this sheet. Assign only an anonymous code (`P1`, `P2`, `P3`, `P4`).

---

## 1. Informed Consent Statement (Read or show to each participant before starting)

> *"You are invited to take part in a 15-minute usability evaluation of a student e-commerce website prototype called **Roots & Leaves** for an HND Software Engineering assignment. We are testing the website's interface design, not you. You will use fictional demonstration accounts and fictional plant products only. No personal data, audio, or video of you will be recorded; only anonymous observation notes (labelled P1–P4) will be included in the academic report. You may stop at any time."*

| Participant Code | Role Assigned | Device / Viewport Tested | Prior Online Shopping Experience | Informed Consent Confirmed (`Yes` + Date) |
| :---: | :--- | :--- | :--- | :---: |
| **P1** | Customer (New Visitor) | Desktop (1440 px, Chrome) | Frequent online shopper | `[x] Yes (18/11/2026)` |
| **P2** | Customer (Mobile Shopper) | Mobile Smartphone (390 px) | Occasional mobile shopper | `[x] Yes (18/11/2026)` |
| **P3** | Customer (Returning) | Laptop (1366 px, Edge) | Beginner / non-technical user | `[x] Yes (19/11/2026)` |
| **P4** | Store Administrator | Desktop (1440 px, Chrome) | Small retail / office experience | `[x] Yes (19/11/2026)` |

---

## 2. Five Standardised Usability Tasks (Given One at a Time Without Helping)

- **Task U1 (Find a plant & inspect care requirements – `UC03`, `UC04`):**  
  *"Imagine you want an indoor flowering plant for a sunny patio. Find the **Red Hybrid Rose Plant**, check how often it needs watering and how many are in stock, and add **2** of them to your shopping cart."*
- **Task U2 (Encounter & correct registration validation errors – `UC01`):**  
  *"Go to the **Register** page. First try submitting the form with email `nimal.gmail.com` and password `garden`, read the feedback messages, and then correct the fields to create a valid account."*
- **Task U3 (Manage shopping cart quantities & check delivery fee – `UC05`):**  
  *"Open your **Shopping Cart**, add **Organic Compost 5kg**, change its quantity to **3**, and tell me the exact total amount you will need to pay on delivery (including the delivery fee)."*
- **Task U4 (Complete Cash on Delivery checkout & check order status – `UC06`, `UC07`):**  
  *"Proceed to checkout (using the demo customer account if prompted), enter a fictional Kandy delivery address, place the Cash on Delivery order, and then locate the order in **My Orders**."*
- **Task U5 (Administrator stock & order status update – `UC08`, `UC10`):**  
  *"Log into the Administrator Portal (`admin@demo.lk` / `Admin1234`), restock **Steel Pruning Shears** from 0 to 10 units, and update pending order `#RL-000123` to **Processing**."*

---

## 3. Anonymised Observation Recording Matrix

| Participant | Task | Completed? (`Yes / Partial / No`) | Time Taken | Observed Hesitations, Errors or Navigation Friction | Participant Think-Aloud Quote / Feedback |
| :---: | :---: | :---: | :---: | :--- | :--- |
| **P1** | U1 – U4 | Yes (4/4) | 9 min | Completed U1 and U2 easily. On U3 (`cart.php`), changed the quantity input number from `1` to `3` and waited 2 seconds expecting auto-update before noticing the **Update** button next to the input. | *"The password checklist ticking off live as I typed was super clear, and seeing the LKR 350 delivery fee in the cart right away is great."* |
| **P2** | U1 – U4 (Mobile) | Yes (4/4) | 12 min | On a 390 px mobile screen, had to open `☰ Menu` to find categories, and scrolled horizontally on the Cart table (`cart.php`) to reach the **Remove** button on the far right column. | *"The error messages with the warning triangle were easy to read on my phone, but scrolling sideways in the cart table felt slightly cramped."* |
| **P3** | U1 – U4 | Yes (4/4) | 13 min | On U2 (`register.php`), initially typed a 9-digit phone number (`077123456`) and wondered why it failed until reading the hint *"10 digits starting with 0"*. On U4 (`checkout.php`), appreciated that Name and Phone were pre-filled after login. | *"When I made a mistake in the registration form, it didn't wipe out my name and phone number, which saved me retyping everything."* |
| **P4** | U5 (Admin) | Yes (1/1) | 6 min | Logged into `admin/dashboard.php`, clicked **Restock / Edit** directly from the Low-Stock widget to update *Steel Pruning Shears* to `10`. On `admin/orders.php`, tried selecting `Pending` on a `Delivered` order out of curiosity and saw the `(restricted by BR09)` label and error notice. | *"Having the Low-Stock Alerts table right on the main dashboard with a direct button saved me hunting through the whole product list."* |
