# Task 2 – P4: Front-End Prototype Documentation (Requirements → Pages → CSS → JS)

**Project:** Roots & Leaves – Nursery & Agro Equipment E-Commerce (BIET Industries client)
**Prototype folder:** `03_Frontend_Prototype/` (open `index.html`; no server needed – or run `python -m http.server 8080` in the project root and visit `http://localhost:8080/03_Frontend_Prototype/`)
**Prepared by:** M L Umaima (Student ID: `col62825`)

## 1. What the prototype is (and is not)

A responsive client-side prototype built with **HTML** (structure and form controls), **CSS** (`css/styles.css` – layout, styling, responsive behaviour) and **JavaScript** (`js/*.js` – validation and interaction). It uses **demonstration product data** (`js/data.js`) and **simulated application states**. There is **no server and no database**.

| Simulated item | How it is simulated | Labelled on screen as |
|---|---|---|
| Login | Two fixed demo accounts checked in JavaScript (`customer@demo.lk` / `Demo1234`, `admin@demo.lk` / `Admin1234`). Only a role flag (`customer`/`admin`) is kept in `sessionStorage`, never an email or password. | Blue "Prototype" notice on the login page + yellow banner on every page |
| Shopping cart | Kept in `sessionStorage` for the current tab only so it survives page changes (guest cart, D-08). | Yellow banner |
| Order placement | Validated, then cart is emptied and the confirmation page is shown. No order is stored. | "Prototype demonstration" notice on checkout and confirmation |
| Admin changes (stock, status, categories) | Validated, then a message says the change is simulated and **nothing is saved**. | "PROTOTYPE" banner + info message after each action |
| Registration | Validated only. **Nothing is stored** in any form (no localStorage, sessionStorage, cookies, or server). A valid form shows a demonstration success message and clears itself. | Blue notice on the page |

## 2. Requirements → pages → styles → scripts

| UC | Requirement (from P1) | Page(s) | Main CSS sections (`styles.css`) | JavaScript |
|---|---|---|---|---|
| UC01 Register | FR01, FR02 – form + validation (BR12) | `register.html` | 6 Forms, 5 Components (alerts) | `register.js` |
| UC02 Login / logout | FR04 | `login.html`, header links on all pages | 6 Forms, 4 Header | `main.js` → `RLPages.login`, `RL.logout` |
| UC03 Browse, search, filter | FR07, FR08, FR09 | `index.html`, `catalogue.html` | 7 Catalogue, 5 Components (badges) | `catalogue.js` (search, category, in-stock, no-results state); `main.js` header search |
| UC04 Product details | FR10 | `product.html?id=n` | 7 Catalogue (details layout, qty) | `main.js` → `RLPages.product` (includes "product not found" state) |
| UC05 Manage cart | cart add / update / remove | `cart.html` (+ add buttons on cards and details) | 8 Cart and tables | `main.js` → `RL.addToCart`, `RLPages.cart` (empty cart, out-of-stock and quantity limit messages) |
| UC06 Checkout (COD) | login required at checkout, delivery form, totals | `checkout.html`, `order-confirmation.html` | 6 Forms, 8 Cart (summary) | `main.js` → `RLPages.checkout` (required fields, phone format) |
| UC07 Order history | customer sees only own orders | `orders.html` | 8 Tables, badges | `main.js` → `RLPages.orders` (login gate) |
| UC08 Manage products & stock | FR17–FR18 | `admin-products.html`, `admin-dashboard.html` | 9 Admin | `main.js` → `RLPages.admin` (stock must be whole number ≥ 0) |
| UC09 Manage categories | FR19 | `admin-categories.html` | 9 Admin | `main.js` → category form validation |
| UC10 Manage orders / status | status flow D-10 | `admin-orders.html` | 9 Admin, status badges | `main.js` → status select + simulated update |
| Role-based admin protection | FR06 | all `admin-*.html` | 9 Admin | `RLPages.admin` shows "Access denied" unless the simulated role is `admin` |
| Responsive layouts (catalogue, registration, cart) | brief Task 1/2 | all pages | 10 Responsive (breakpoints 900px, 600px) | menu toggle in `main.js` |
| Accessibility (LO1) | inclusive design | all pages | skip link, `:focus-visible`, contrast tokens (D-07) | `aria-invalid`, `role="alert"`, `aria-live` result count |

## 3. File inventory

```
03_Frontend_Prototype/
  index.html  catalogue.html  product.html  register.html  login.html
  cart.html  checkout.html  order-confirmation.html  orders.html
  admin-dashboard.html  admin-products.html  admin-categories.html  admin-orders.html
  css/styles.css          design tokens, layout, components, responsive rules
  js/data.js              fictional products, categories, demo orders
  js/main.js              shared header/footer, cart simulation, page logic
  js/register.js          registration validation (standalone, reused by Tailwind page)
  js/catalogue.js         search/filter (standalone, reused by Tailwind page)
  images/                 (products use emoji illustrations; no external images used)
```

## 4. Registration validation rules (documented for P4 / M2)

| Field | Rule | Error message |
|---|---|---|
| Full name | required; 2+ characters; letters, spaces, `. ' -` only | "Please enter your full name" / "Full name can only contain letters, spaces, . ' and -" |
| Email | required; must match `name@domain.tld` **format** | "Please enter a valid email address, e.g. name@example.com" |
| Phone | required; 10 digits starting with 0 | "Enter a 10-digit phone number, e.g. 0771234567" |
| Password | required; 8+ characters; at least 1 letter; at least 1 number (BR12/D-12) | "Password needs at least 8 characters, at least one number" (lists only the failed rules) |
| Confirm password | required; equals password | "Passwords do not match" |

**Behaviour:** the form never submits anywhere (`preventDefault`). On submit, every field is checked, an error summary appears, and focus moves to the first invalid field. After the first submit, each field is re-checked as the user types, so a message disappears as soon as the value is corrected. Passwords have a live ✔/✖ rule checklist and a Show/Hide button.

**Format vs existence:** the email check only tests that the text *looks like* an email address (something@domain.tld). It cannot tell whether that mailbox exists; that would need the server to send a confirmation email, which is outside the agreed scope. This client-only prototype also cannot detect duplicate accounts – that is handled by the database in Task 3.

## 5. Acknowledgements
- Fonts: Poppins and Open Sans (Google Fonts, SIL Open Font Licence).
- Product pictures are Unicode emoji used as placeholders – no third-party images or templates.
- **AI use:** AI assistance was used during learning to help scaffold boilerplate HTML/CSS/JS templates and structure documentation drafts. I personally reviewed, tested, and customized the validation logic (`register.js`), catalogue filtering (`catalogue.js`), responsive breakpoints (`styles.css`), Tailwind comparison experiments, and business rule implementations (`BR01–BR15`), and verified that registration details are never stored in browser storage or on a server during Task 2.
