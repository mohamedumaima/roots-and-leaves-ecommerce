# Task 1 – M1: Annotated Storyboards, Traceability Matrix & Design Assessment

**Unit 09:** Web Design and Development  
**System:** Roots & Leaves – Nursery & Agro Equipment E-Commerce  
**Target Criterion:** LO1 - M1 ("Assess how effectively the proposed designs fulfil each use case and its associated requirements. Develop annotated storyboards to explain the scenarios, identify design gaps and justify improvements.")  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Date:** 11 November 2026  
**Figma Prototype Link:** `https://www.figma.com/design/IJjl3ZpyoGE3fUua71priv/Roots---Leaves---E-Commerce-UI-Prototype?node-id=2-2&t=fjEgLwYVngot1dAB-1`  

---

## 1. Introduction & Purpose of Storyboarding

In user experience (UX) engineering, a storyboard is a graphic organizer that illustrates a sequence of user interactions and system responses over time. While individual wireframes and mock-ups illustrate static screen layouts, storyboarding allows developers and stakeholders to evaluate the end-to-end **user journey**, verifying whether real customers and store managers can accomplish their functional goals without encountering dead-ends or friction.

This document presents:
1. **Annotated Storyboards for Four Key User Journeys** representing both primary and alternative/error workflows as mandated by the assignment brief.
2. **Analysis of Design Gaps & Justification of UI/UX Improvements** documenting how initial design limitations were identified and resolved.
3. **Comprehensive Requirements-to-Design Traceability Matrix** linking all ten use cases (UC01–UC10) and business rules directly to visual wireframes, Figma mock-ups, and subsequent code artefacts.

---

## 2. Four End-to-End User Journey Storyboards

### Journey 1: New Customer Registration, Plant Discovery & Order Placement
* **Actor:** New Customer (Visiting for the first time)  
* **Use Cases Covered:** UC01 (Register), UC03 (Search & Filter), UC04 (View Details), UC05 (Manage Cart), UC06 (Place Order with COD)  
* **Scenario:** A gardening enthusiast visits the Roots & Leaves website to create an account, search for an indoor flowering plant, inspect its care instructions, add it to their basket, and check out using Cash on Delivery.

```
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 1: Registration Form                               | STEP 2: Product Discovery (Catalogue & Filter)                    |
| Frame: WF06 / Figma Frame 04                            | Frame: WF02 / Figma Frame 02                                      |
|                                                         |                                                                   |
| [ Customer enters Name, Email, Phone, Password ]        | [ Customer navigates to "Shop All", clicks "Indoor Plants" filter ]|
| System validates input:                                 | System queries active products:                                   |
| • Checks email structure (user@domain.com)              | • Displays 8 plant cards with live stock tags and prices          |
| • Checks password length (8+ chars, letter + number)    | • Customer filters by "In Stock" only to avoid sold-out items      |
| Result: "✓ Account successfully registered. Please login"| Result: Grid updates instantly to show "Red Hybrid Rose Plant"    |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 3: Product Inspection & Quantity Selection         | STEP 4: Cart Management & Line Totals                             |
| Frame: WF05 / Figma Frame 03                            | Frame: WF09 / Figma Frame 06                                      |
|                                                         |                                                                   |
| [ Customer clicks "Red Hybrid Rose Plant" card ]        | [ Customer opens cart icon ]                                      |
| System presents details:                                | System calculates:                                                |
| • High-res photos, LKR 850 unit price                   | • Line Total: 2 x LKR 850 = LKR 1,700                             |
| • Live stock availability ("12 units in stock")         | • Islandwide Flat Delivery: LKR 350                               |
| • Selects quantity = 2, clicks "Add to Cart"            | • Grand Total = LKR 2,050                                         |
| Result: Cart counter increments to (2); toast shown     | Result: Summary card updates; "Proceed to Checkout" active        |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 5: Checkout & Delivery Information                 | STEP 6: Order Confirmation & Receipt                              |
| Frame: WF11 / Figma Frame 07                            | Frame: WF12 / Figma Frame 08                                      |
|                                                         |                                                                   |
| [ Customer reviews prefilled Name and Phone ]           | [ Customer lands on confirmation screen ]                         |
| • Customer enters street address: "42 Peradeniya Rd"    | System outputs:                                                   |
| • City: "Kandy"                                         | • Unique Order Number: #RL-000123                                 |
| • Payment confirmed: Cash on Delivery (COD)             | • Status: "Pending"                                               |
| • Customer clicks "Confirm & Place Order"               | • Cash due on delivery: LKR 2,050                                 |
| Result: Server reduces rose plant stock from 12 to 10   | Result: Cart empties to (0); order saved to database              |
+-----------------------------------------------------------------------------------------------------------------------------+
```

* **Alternative Condition Handled:** If stock becomes exhausted between cart addition and order submission (concurrent shopper), the checkout rejects the submission with a clear notice: *"Sorry, only 1 unit of Red Hybrid Rose Plant is now available. Please update your cart"* (UC06 A4).

---

### Journey 2: Customer Encounters Invalid Registration Input and Corrects It
* **Actor:** New Customer  
* **Use Cases Covered:** UC01 (Register account), UC01 A1–A5 (Validation error states)  
* **Scenario:** A user attempts to submit the customer registration form with incomplete and malformed details, observes clear visual error feedback, rectifies the mistakes, and successfully completes registration.

```
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 1: Incomplete Initial Submission                   | STEP 2: Real-Time Form Error Feedback                             |
| Frame: WF06 (Error State) / Figma Frame 04              | Frame: WF06 (Error State) / Figma Frame 04                        |
|                                                         |                                                                   |
| Customer fills partial data:                            | System intercepts submission and highlights offending fields:     |
| • Full Name: [ Left Blank ]                             | 1. Full Name: Red border + "⚠ Full name is required (A1)"         |
| • Email: "nimal.gmail.com" (missing '@')                | 2. Email: Red border + "⚠ Invalid email format (missing '@') (A2)"|
| • Phone: "0771234567" (Valid)                           | 3. Password: Red border + "⚠ Must be 8+ chars with letter+num(A3)"|
| • Password: "abc" (Too short, no digit)                 | 4. Confirm Password: Red border + "⚠ Passwords do not match (A4)" |
| • Confirm: "xyz" (Mismatch)                             | Notice: Valid phone number remains intact (no wipeout) (A7)       |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 3: User Correction of Each Field                   | STEP 4: Successful Validation Outcome                             |
| Frame: WF06 / Figma Frame 04                            | Frame: WF06 / Figma Frame 04                                      |
|                                                         |                                                                   |
| User rectifies each field step-by-step:                 | Form re-evaluation:                                               |
| • Enters "Nimal Perera"                                 | • All 5 validation rules pass cleanly                             |
| • Enters "nimal@example.com"                            | • Error banners clear automatically                               |
| • Enters password "NimalPass2026"                       | System displays demonstration success message:                    |
| • Re-enters matching "NimalPass2026"                    | "✓ Registration details are valid! (Client-Side Prototype)"        |
| Clicks "Create Customer Account"                        | Direct link to Login page enabled (UC01 Outcome)                  |
+-----------------------------------------------------------------------------------------------------------------------------+
```

* **Key UX Design Principle Applied:** Error messages use explicit text descriptions combined with red outline borders and warning symbols (`⚠`), fulfilling WCAG accessibility guidelines (NFR02) which forbid relying on colour alone to convey status.

---

### Journey 3: Returning Customer Orders Equipment and Views Personal Order History
* **Actor:** Registered Returning Customer  
* **Use Cases Covered:** UC02 (Login), UC03 (Search), UC05 (Cart), UC06 (Checkout), UC07 (View Own Orders)  
* **Scenario:** A previously registered customer logs into their account, searches for watering equipment, purchases a hose reel, and verifies their personal order history to check delivery progress.

```
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 1: Customer Login & Session Establishment          | STEP 2: Keyword Search & Product Selection                        |
| Frame: WF08 / Figma Frame 05                            | Frame: WF04 & WF05 / Figma Frame 02 & 03                          |
|                                                         |                                                                   |
| Customer navigates to login:                            | In top header search bar:                                         |
| • Enters email: "customer@example.com"                  | • Customer types "hose" and presses Enter                         |
| • Enters password and clicks "Log In"                   | • System returns 2 watering products                              |
| System authenticates credentials:                       | Customer opens "Heavy Duty Garden Hose 15m" (LKR 2,400)           |
| • Starts authenticated session                          | • Verifies availability: "Low Stock - Only 2 units left"          |
| • Updates navigation header: "Hi, Nimal | My Orders"    | • Clicks "+ Add to Cart" (Cart count: 1)                          |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 3: Quick Checkout with Saved Profile               | STEP 4: Order Confirmation & Invoice Generation                   |
| Frame: WF11 / Figma Frame 07                            | Frame: WF12 / Figma Frame 08                                      |
|                                                         |                                                                   |
| Customer navigates to checkout:                         | System generates receipt:                                         |
| • Saved delivery address pre-populates automatically    | • Order Reference: #RL-000124                                     |
| • Order Summary: Hose (LKR 2,400) + Delivery (LKR 350)  | • Status: "Pending"                                               |
| • Total to pay on delivery = LKR 2,750                  | • Total COD Due: LKR 2,750                                        |
| Customer confirms Cash on Delivery                      | Stock for 15m hose decrements from 2 to 1 in inventory            |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 5: Navigating to Order History                     | STEP 6: Inspecting Specific Order Details                         |
| Frame: WF13 / Figma Frame 09                            | Frame: WF13 (Modal View) / Figma Frame 09                         |
|                                                         |                                                                   |
| Customer clicks "My Orders" in header navigation:       | Customer clicks "View Invoice" on #RL-000124:                     |
| System queries database for orders matching user's ID:  | System displays breakdown:                                        |
| • Displays table with 2 orders:                         | • Garden Hose 15m x 1 = LKR 2,400                                 |
|   1. #RL-000124 | 11 Nov 2026 | LKR 2,750 | [Pending]   | • Delivery fee = LKR 350                                          |
|   2. #RL-000089 | 15 Oct 2026 | LKR 1,500 | [Delivered] | • Delivery Address: 42 Peradeniya Rd, Kandy                       |
| Result: Only customer's own orders are accessible (BR15)| • Real-time status badge: "Pending Courier Pickup"                |
+-----------------------------------------------------------------------------------------------------------------------------+
```

* **Security & Boundary Enforcement:** If the customer attempts to alter the URL parameter to inspect another customer's order (e.g. `order_details.php?id=99`), the server authorization routine intercepts the request, returning an *"Order Not Found"* error to prevent unauthorized data exposure (BR15, UC07 A2).

---

### Journey 4: Administrator Inventory Update & Order Status Management
* **Actor:** Store Administrator / Warehouse Manager  
* **Use Cases Covered:** UC02 (Admin Login), UC08 (Manage Products & Stock), UC10 (View & Update Order Status)  
* **Scenario:** An authorized manager logs into the administrative portal, reviews low-inventory items, restocks seedling supplies, inspects incoming customer orders, and advances an order from *Pending* to *Processing*.

```
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 1: Secure Admin Login & Dashboard Overview         | STEP 2: Low-Stock Inventory Inspection                            |
| Frame: WF08 & WF14 / Figma Frame 05 & 13                | Frame: WF14 & WF15 / Figma Frame 14                               |
|                                                         |                                                                   |
| Manager logs in with admin credentials:                 | Manager views "Low Stock Inventory Alerts" widget:                |
| • Role verified as 'admin' in session (FR06)            | • Flags: "Garden Hose 15m" (1 unit left)                          |
| • Redirected directly to Admin Dashboard                | • Flags: "Hand Trowel & Fork Set" (0 units left - Out of Stock)   |
| Dashboard displays 4 KPI Metric Cards:                  | Manager clicks "Products & Stock" navigation link                 |
| • Products: 32 | Low Stock: 4 | Pending COD Orders: 5   | • Table lists all 32 items with live inline stock edit inputs     |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 3: Restocking Inventory & Live Catalogue Sync      | STEP 4: Customer Order Intake & Verification                      |
| Frame: WF15 / Figma Frame 14                            | Frame: WF18 / Figma Frame 15                                      |
|                                                         |                                                                   |
| On "Hand Trowel & Fork Set":                            | Manager clicks "Orders & Status" in admin sidebar:                |
| • Manager changes stock input from "0" to "25"          | System displays all customer orders:                              |
| • Clicks "Save" button inline                           | • Manager filters table by "Pending Orders"                       |
| System updates MariaDB product record:                  | • Locates Order #RL-000123 (Customer: Nimal Perera, LKR 4,750)    |
| • Status automatically changes from "Out" to "In Stock" | • Clicks "View Items" to check plant packaging requirements       |
| Result: Public catalogue Add to Cart button re-activates| Confirms 2x Rose Plants and 1x Hose are packed in nursery crate   |
+-----------------------------------------------------------------------------------------------------------------------------+
| STEP 5: Updating Order Status to "Processing"           | STEP 6: Customer-Facing Real-Time Reflection                      |
| Frame: WF18 / Figma Frame 15                            | Frame: WF13 (Customer View) / Figma Frame 09                      |
|                                                         |                                                                   |
| In order row #RL-000123:                                | Customer Nimal Perera checks "My Orders" on the public site:      |
| • Manager selects dropdown: "Pending" → "Processing"    | System renders updated status:                                    |
| • Clicks "Update Status" button                         | • Badge changes from Yellow "Pending" to Blue "Processing"        |
| System validates transition against workflow (BR09):    | • Informs customer: "Your order is being prepared for dispatch"   |
| • Success banner: "✓ Order #RL-000123 status updated"   | Result: Consistent cross-actor operational alignment               |
+-----------------------------------------------------------------------------------------------------------------------------+
```

* **Alternative Condition Handled:** If the manager cancels an order due to customer telephone request, selecting *"Cancelled"* triggers an automated database transaction that restocks the 2 rose plants and 1 hose back into warehouse inventory (BR08, UC10 A2).

---

## 3. Requirements-to-Design Traceability Matrix

The table below demonstrates full traceability across the project lifecycle, mapping every institute Use Case (UC01–UC10) and Business Rule (BR) to its corresponding paper wireframe (P2), high-fidelity Figma screen (P3), front-end prototype page (Task 2 / P4), back-end implementation file (Task 3 / P6), and future test plan identifier (Task 4 / P7).

| Use Case ID | Requirement Description | Key Business Rules | Wireframe Sheet (P2) | Figma Screen / Frame (P3) | Prototype File (Task 2 – P4/M3) | PHP Backend File (Task 3 – P6) | Test Case ID (Task 4 – P7) |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **UC01** | Customer Registration & Validation | BR12, BR13, FR01, FR02, FR03 | WF06 (D), WF07 (M) | `05_Register_Desktop`, `12_Register_Mobile` (Row 2 & Row 3) | `register.html`, `js/register.js` (+ Tailwind `register.html`) | `register.php`, `includes/functions.php` | `TC-01` to `TC-06`, `TC-RT-01`, `TC-REG-01` |
| **UC02** | User Login, Session Handling & Logout | BR02, BR03, FR03–FR06 | WF08 (D) | `06_Login_Desktop` (Row 2) | `login.html`, `js/main.js` | `login.php`, `logout.php`, `includes/functions.php` | `TC-07` to `TC-12` |
| **UC03** | Product Browsing, Keyword Search & Category Filtering | BR01, BR14, FR07, FR08, FR09 | WF01 (D), WF02 (D), WF03 (M), WF04 (D) | `01_Home`, `02_Catalogue`, `03_Search_NoResults`, `11_Catalogue_Mobile` (Row 1 & Row 3) | `index.html`, `catalogue.html`, `js/catalogue.js`, `js/data.js` (+ Tailwind `catalogue.html`) | `index.php`, `catalogue.php`, `includes/db.php` | `TC-13` to `TC-18`, `TC-RT-02`, `TC-REG-02` |
| **UC04** | Product Details, Availability & Care Guide | BR01, BR07, BR14, FR10 | WF05 (D) | `04_Product_Details_Desktop` (Row 1) | `product.html`, `js/main.js` | `product.php` | `TC-19` to `TC-21` |
| **UC05** | Shopping Cart, Quantities & Totals Calculation | BR04, BR06, BR07, FR11, FR12 | WF09 (D), WF10 (M) | `07_Cart_Desktop`, `13_Cart_Mobile` (Row 2 & Row 3) | `cart.html`, `js/main.js` | `cart.php`, `includes/functions.php` | `TC-22` to `TC-25` |
| **UC06** | Checkout & Order Placement (Cash on Delivery) | BR02, BR05, BR06, BR07, BR08, FR13–FR15 | WF11 (D), WF12 (D) | `08_Checkout_Desktop`, `09_Order_Confirmation_Desktop` (Row 2) | `checkout.html`, `order-confirmation.html`, `js/main.js` | `checkout.php`, `order-confirmation.php` | `TC-26` to `TC-29` |
| **UC07** | Customer Own Order History & Details | BR02, BR15, FR16 | WF13 (D) | `10_Order_History_Desktop` (Row 2) | `orders.html`, `js/main.js` | `orders.php`, `order-details.php` | `TC-30`, `TC-31` |
| **UC08** | Admin Product CRUD & Live Stock Management | BR03, BR10, BR14, FR17, FR18, FR22 | WF14 (D), WF15 (D), WF16 (D) | `14_Admin_Dashboard`, `15_Admin_Products` (Row 4) | `admin-dashboard.html`, `admin-products.html`, `js/main.js` | `admin/dashboard.php`, `admin/products.php` | `TC-32` to `TC-37`, `TC-RT-03`, `TC-REG-03` |
| **UC09** | Admin Category Taxonomy Management | BR03, BR11, FR19 | WF17 (D) | `16_Admin_Categories_Desktop` (Row 4) | `admin-categories.html`, `js/main.js` | `admin/categories.php` | `TC-38` to `TC-40` |
| **UC10** | Admin Order Tracking & Status Lifecycle Updates | BR03, BR08, BR09, FR20–FR22 | WF14 (D), WF18 (D) | `14_Admin_Dashboard`, `17_Admin_Orders_Desktop` (Row 4) | `admin-dashboard.html`, `admin-orders.html`, `js/main.js` | `admin/orders.php` | `TC-41` to `TC-44`, `TC-RT-04`, `TC-REG-04` |

---

## 4. Design Assessment, Gap Identification & Justification of Improvements

In accordance with the **M1 grading criteria**, the initial wireframes were critically evaluated against real-world usability benchmarks, accessibility standards (WCAG 2.2 AA), and the project's operational scenario. Four notable design gaps were identified during review and proactively rectified in the final design mock-ups:

### Design Gap 1: Ambiguity in Delivery Costs on the Cart Screen
* **Initial Wireframe Limitation:** The earliest conceptual draft displayed only an items subtotal in the cart and deferred the delivery charge to the final checkout confirmation.
* **Observed Risk:** Usability research indicates that unexpected shipping charges at checkout are the leading cause of e-commerce cart abandonment.
* **Implemented Improvement:** A transparent, itemized cost breakdown was introduced directly on the Shopping Cart screen (WF09 / Figma Frame 06), clearly showing: *Items Subtotal + Islandwide Delivery Fee (LKR 350) = Grand Total*.
* **Academic Justification:** Aligns with Jakob Nielsen’s Usability Heuristic #1 (*Visibility of System Status*) and ensures customers have complete fiscal transparency before initiating checkout.

### Design Gap 2: Risk of Hard-Deleting Products with Historical Orders
* **Initial Wireframe Limitation:** The initial admin product list featured an unconditional red "Delete" button for every item.
* **Observed Risk:** In relational database systems, deleting a primary key record (`product_id`) referenced as a foreign key in past order items causes referential integrity failure (`FOREIGN KEY CONSTRAINT RESTRICT`) or corrupts past customer invoices if cascaded.
* **Implemented Improvement:** A dual-state management model was introduced (WF15 / BR10). If a product exists in past orders, the system automatically replaces hard deletion with a **"Set to Inactive"** toggle, cleanly hiding the item from the customer shop while preserving historical invoice accuracy.
* **Academic Justification:** Maintains data integrity (Codd’s Relational Database Rules) and prevents database exception crashes in production.

### Design Gap 3: Relying on Colour Alone for Form Validation Feedback
* **Initial Wireframe Limitation:** Early registration drafts highlighted invalid input boxes merely by turning their border red.
* **Observed Risk:** Red-green colour-blind users or individuals with low-vision monitors cannot reliably distinguish red borders from dark grey borders.
* **Implemented Improvement:** Updated WF06 to combine three distinct visual indicators:
  1. High-contrast coloured border (`#B3261E`).
  2. Distinct visual warning glyph (`⚠`).
  3. Descriptive, actionable text directly beneath the field (e.g. *"Please enter a 10-digit phone number starting with 0"*).
* **Academic Justification:** Directly satisfies WCAG 2.2 Criterion 1.4.1 (*Use of Color*) and ensures full compliance with the brief’s requirement for inclusive web interface design (LO1).

### Design Gap 4: Dead-End Experience on Zero Search Results
* **Initial Wireframe Limitation:** When a customer typed an unmatched keyword, the page returned a blank white canvas.
* **Observed Risk:** Users perceived the website as broken or froze their shopping session.
* **Implemented Improvement:** Designed an explicit Empty State Screen (WF04 / Frame B) featuring an explanatory message, suggested keywords, a one-click *"Clear Filters"* button, and a prominent link back to the complete 24-product catalogue.
* **Academic Justification:** Conforms to Nielsen's Heuristic #9 (*Help users recognize, diagnose, and recover from errors*).
