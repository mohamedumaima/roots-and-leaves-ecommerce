# Task 1 – P3: Figma Mock-Up & Interactive Prototyping Guide

**Target System:** Roots & Leaves – Nursery & Agro Equipment E-Commerce  
**Design Direction:** "Fresh Garden" (Leaf Green `#2F5D3A`, Earth Brown `#6B4F35`, Cream `#FAF7F0`)  
**Target Criterion:** LO1 - P3 ("Create Figma-assisted mock-ups based on the wireframes, demonstrating a consistent visual style and linked navigation through the main customer and administrator journeys.")

---

## 1. What is Figma? (Simple Beginner Explanation)

Think of Figma as a digital drawing board on the web.
- Unlike paper wireframes (which were plain black, white, and grey sketches), **Figma mock-ups are high-fidelity**. This means they have **real colours**, **real fonts**, **clean buttons**, and **sample plant/tool photos**.
- Figma also lets you connect screens together with clickable links (an **interactive prototype**). When your tutor presses the **Present ▶** button, they can click "Add to Cart" or "Register" and watch the website change screens just like a real website!

---

## 2. Setting Up Your Free Figma File (Step-by-Step)

1. Open your browser and go to **[figma.com](https://www.figma.com)**.
2. Sign in or create a free account (use your student email if possible).
3. On the top right, click the blue button: **`+ Design file`**.
4. At the top left, double-click the file name (e.g. *Untitled*) and rename it to:  
   `Roots & Leaves - E-Commerce UI Prototype`

---

## 3. Setting Up Your "Fresh Garden" Design Tokens

To get full marks for **"consistent visual style"**, set up your colour styles in Figma before building screens:

| Style Name | Hex Code | Role in Design |
| :--- | :--- | :--- |
| **Primary Green** | `#2F5D3A` | Navigation headers, primary buttons ("Add to Cart", "Place Order") |
| **Deep Forest** | `#1B3821` | Admin sidebar background, main headings text |
| **Earth Brown** | `#6B4F35` | Secondary buttons, category pill tags, agro-equipment accents |
| **Warm Cream** | `#FAF7F0` | Webpage canvas background |
| **Pale Leaf Surface** | `#E8F1E4` | Product card surfaces, info boxes, summary cards |
| **Sunflower Yellow** | `#F2B134` | "Low Stock" / "Pending" status badges (use dark text) |
| **Alert Red** | `#B3261E` | Validation errors, "Out of Stock" badges, remove actions |
| **Success Green** | `#1E7B3C` | "In Stock" badges, order placed confirmation checkmarks |

### Fonts to Select in Figma:
- **Headings & Logo:** `Poppins` (Bold / Semi-bold)
- **Body text & Labels:** `Open Sans` (Regular / Medium)

---

## 4. The 3 Magic Keys in Figma

You only need to know 3 keyboard shortcuts:
1. **Press `F` (Frame tool):** Click anywhere on the canvas or pick **Desktop (1440 × 1024)** or **Phone (iPhone 14/15 393 × 852)** from the right sidebar. This creates a screen container.
2. **Press `R` (Rectangle tool):** Click and drag to create boxes for buttons, navigation bars, and product cards.
   - *Tip:* On the right sidebar, change **Corner Radius** to `6` or `8` to make rounded modern buttons!
3. **Press `T` (Text tool):** Click anywhere inside a frame to type headings, prices, or descriptions.

---

## 5. Screens to Create in Your Figma File

Group your frames neatly on your canvas from left to right:

### Section A: Customer Journey Screens
1. **Frame 01: Home Page (Desktop)**
   - Top Bar: Logo `🌱 Roots & Leaves`, Search bar, Nav links (*Home, Shop, Plant Care, Contact*), `Login`, `Register`, `🛒 Cart (0)`.
   - Hero Section: Dark green `#2F5D3A` banner with headline *"Grow Your Garden with Roots & Leaves"*, *"Shop Plants"* button.
   - Category Shortcuts: 5 cards with photos (*Indoor Plants, Seedlings, Gardening Tools, Watering Kits, Fertilizers*).
   - Featured Grid: 4 product cards showing image, title, price (LKR), availability badge, and `+ Add to Cart` button.
   - Footer: Cash on Delivery notice, customer service contacts, copyright.

2. **Frame 02: Product Catalogue & Filter (Desktop)**
   - Left Sidebar: Category radio list (*All, Plants, Seedlings, Tools, Watering*), In-stock checkbox.
   - Main Grid: 6 product cards with clear pricing and stock badges (*In Stock / Low Stock / Out of Stock*).

3. **Frame 03: Product Details Page (Desktop)**
   - Large plant image, title, price (`LKR 850`), stock status (`✓ In Stock - 12 available`).
   - Quantity selector `[-] [ 1 ] [+]` and large primary button `🛒 Add to Shopping Cart`.
   - Plant care guidelines (*Watering, Sunlight, Soil requirements*).

4. **Frame 04: Customer Registration (Desktop)**
   - Form card centered on `#FAF7F0` background.
   - Fields: Full Name, Email, Mobile Phone, Password, Confirm Password.
   - Helper text: *"Must be 8+ characters with at least 1 letter and 1 number"*.
   - Button: `Create Customer Account` (Primary Green).

5. **Frame 05: Customer Login (Desktop)**
   - Form card with Email, Password, `Log In` button.
   - Info message: *"Please log in to complete your Cash on Delivery checkout"*.

6. **Frame 06: Shopping Cart (Desktop)**
   - Table with 3 items (*Rose Plant, Garden Hose 15m, Chilli Seedling Pack*), unit prices, quantity buttons, line totals.
   - Order summary card on the right: Subtotal (`LKR 4,400`), Delivery Fee (`LKR 350`), Grand Total (`LKR 4,750`).
   - Button: `Proceed to Checkout →`.

7. **Frame 07: Checkout Page (Desktop)**
   - Delivery Address Form: Full Name, Phone, Street Address, City, Postal Code, Delivery Notes.
   - Payment Box: Highlighted with `Cash on Delivery (COD) Only`.
   - Button: `Confirm & Place Order (LKR 4,750)`.

8. **Frame 08: Order Confirmation Receipt (Desktop)**
   - Big green checkmark icon: *"Thank You! Your Order Has Been Placed"*.
   - Order Reference: `#RL-000123` | Status: `Pending`.
   - Reminder: *"Please prepare exact cash of LKR 4,750 on delivery"*.
   - Buttons: `View in My Orders` and `Continue Shopping`.

9. **Frame 09: Customer Order History (Desktop)**
   - Table listing `#RL-000123` with status badge `Pending` and invoice breakdown.

### Section B: Mobile Responsive Screens (Required by Brief!)
10. **Frame 10: Catalogue (Mobile - 393 × 852)**
    - Hamburger menu `☰`, Logo, Cart icon `🛒 (2)`.
    - Single-column stacked product cards with large touch-friendly buttons.
11. **Frame 11: Registration (Mobile - 393 × 852)**
    - Single-column vertical thumb-friendly form.
12. **Frame 12: Cart (Mobile - 393 × 852)**
    - Stacked item cards with sticky total and checkout button.

### Section C: Administrator Portal Screens
13. **Frame 13: Admin Dashboard (Desktop)**
    - Dark green `#1B3821` sidebar navigation (*Dashboard, Products, Categories, Orders*).
    - 4 Metric Cards: *Total Products (32), Low Stock Alerts (4), Pending Orders (5), Total Delivered (16)*.
    - Low stock table and recent orders table.
14. **Frame 14: Admin Product & Stock Management (Desktop)**
    - Table with inline editable stock inputs and `Active / Inactive` status toggles.
15. **Frame 15: Admin Orders & Status Management (Desktop)**
    - Table of customer orders with status dropdown (`Pending → Processing → Dispatched → Delivered`).

---

## 6. How to Make It Interactive (Prototype Tab)

The brief requires **"linked navigation through the main customer and administrator journeys"**.

1. In Figma, click the **`Prototype`** tab in the top-right properties panel.
2. When you hover over any button (like `Shop Now` or `+ Add to Cart`), a small **blue circle with a plus (+)** appears on the edge of the button.
3. Click and **drag the blue line (noodle)** from the button to the destination screen:
   - Button `Shop Now` on Home Frame ➔ Drag to **Catalogue Frame**.
   - Product Card on Catalogue ➔ Drag to **Product Details Frame**.
   - Button `Add to Cart` on Details ➔ Drag to **Shopping Cart Frame**.
   - Button `Proceed to Checkout` on Cart ➔ Drag to **Login / Checkout Frame**.
   - Button `Place Order` on Checkout ➔ Drag to **Order Confirmation Frame**.
   - Link `My Orders` on Header ➔ Drag to **Order History Frame**.
   - Button `Admin Portal` ➔ Drag to **Admin Dashboard Frame**.
4. In the interaction popup, set:
   - **Trigger:** *On click*
   - **Action:** *Navigate to*
   - **Animation:** *Instant* or *Smart Animate (Ease out 300ms)*.

---

## 7. How to Test Your Prototype
1. Click the **Present ▶** button (top right of Figma window).
2. A new tab opens showing your interactive website mockup!
3. Click your buttons and watch the pages transition.

---

## 8. Exporting Evidence for Your Assignment Report

To include your Figma work in your assignment submission:
1. **Get the Share Link:** Click the blue **Share** button (top right) ➔ Set permission to *"Anyone with the link can view"* ➔ Click **Copy link**. Paste this link in your report!
2. **Export Images:** Select all frames (drag a box over them) ➔ On the right sidebar, scroll to the bottom to **Export** ➔ Choose `PNG` at `2x` ➔ Click **Export 15 frames**.
3. Save the exported images into your project folder:  
   `02_Design_Assets/Figma_Exports/`
