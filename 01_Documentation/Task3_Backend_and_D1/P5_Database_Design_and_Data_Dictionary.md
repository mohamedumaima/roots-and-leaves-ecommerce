# Task 3 – P5: Relational Database Design, Entity–Relationship Diagram & Data Dictionary

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Client Scenario:** BIET Industries (Pvt) Ltd  
**Target Criterion:** LO3 – P5 (*"Design and implement a relational SQL database and connect it to the web application using PHP. Provide an entity–relationship diagram, appropriate keys and relationships, and an importable SQL script."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Database Engine:** MySQL-compatible MariaDB 10.11.16 (XAMPP Local) / MySQL (Shared Hosting)  
**SQL Scripts:**  
- Local XAMPP Import: `06_Database/roots_and_leaves.sql`  
- Shared Hosting Import: `06_Database/roots_and_leaves_hosting.sql`  
- Visual ER Diagram: `06_Database/ER_Diagram.svg` (and `06_Database/ER_Diagram.png`)  

---

## 1. Relational Database Overview & Choice of Tables

To fulfil the functional requirements (`FR01–FR22`), business rules (`BR01–BR15`), and ten use cases (`UC01–UC10`) specified in Task 1, a relational SQL database named `roots_and_leaves` was designed using the **InnoDB** storage engine and **`utf8mb4_unicode_ci`** character encoding. InnoDB is required because it enforces foreign-key constraints and supports ACID transactions (`BEGIN`, `COMMIT`, `ROLLBACK`) needed during concurrent Cash on Delivery order placement (`UC06`).

In accordance with the assignment brief (*"Your database should support users, categories, products, orders and order items. Explain any additional tables used"*), the schema uses **five core relational tables** plus **two read-only SQL views**:

| Object Name | Type | Purpose & Mapped Use Cases |
| :--- | :--- | :--- |
| `users` | Base Table | Stores customer and administrator accounts, unique email addresses, bcrypt password hashes, and role assignments (`UC01`, `UC02`). |
| `categories` | Base Table | Stores the product classification taxonomy (*Indoor Plants, Seedlings, Gardening Tools, Watering Kits, Fertilizers, Plant Pots & Planters*) (`UC03`, `UC09`). |
| `products` | Base Table | Stores catalogue items, unit prices in LKR, live stock quantities, care guides, image paths, and active/inactive visibility flags (`UC03`, `UC04`, `UC08`). |
| `orders` | Base Table | Stores customer Cash on Delivery order headers, delivery recipient details, item subtotals, flat delivery fee (`LKR 350.00`), grand totals, and lifecycle status (`UC06`, `UC07`, `UC10`). |
| `order_items` | Base Table | Associative junction table resolving the many-to-many relationship between `orders` and `products`, capturing the historical `unit_price` and `quantity` at the moment of purchase (`UC06`, `UC07`). |
| `v_users_public` | SQL View | Read-only security projection of `users` that **excludes `password_hash`**, allowing safe verification of registered accounts in phpMyAdmin during video demonstrations (`Task 3 Brief Requirement`). |
| `v_order_summary` | SQL View | Read-only summary joining `orders`, `users`, and aggregated `order_items` counts without exposing user credentials. |

*Note on additional tables:* No extra tables were required for shopping carts because guest and customer carts are transient pre-checkout state stored in the server-side PHP session (`$_SESSION['rl_cart']`), which seamlessly persists across login (`BR04`) before being committed permanently to `orders` and `order_items` at checkout.

---

## 2. Entity–Relationship Diagram (ERD)

> **Figure 3.1 – Entity–Relationship Diagram for Roots & Leaves (`06_Database/ER_Diagram.svg` / `ER_Diagram.png`)**

```mermaid
erDiagram
    users ||--o{ orders : "places (1:N)"
    categories ||--o{ products : "classifies (1:N)"
    orders ||--|{ order_items : "contains (1:N)"
    products ||--o{ order_items : "referenced in (1:N)"

    users {
        INT_UNSIGNED user_id PK
        VARCHAR(100) full_name
        VARCHAR(150) email UK
        VARCHAR(15) phone
        VARCHAR(255) password_hash
        ENUM role "customer | admin"
        DATETIME created_at
    }

    categories {
        INT_UNSIGNED category_id PK
        VARCHAR(80) category_name UK
        VARCHAR(80) slug UK
        VARCHAR(255) description
        DATETIME created_at
    }

    products {
        INT_UNSIGNED product_id PK
        INT_UNSIGNED category_id FK
        VARCHAR(120) product_name
        TEXT description
        TEXT care_guide
        DECIMAL(10_2) price
        INT stock_qty
        VARCHAR(16) icon_emoji
        VARCHAR(255) image_path
        TINYINT(1) is_active
        DATETIME created_at
        DATETIME updated_at
    }

    orders {
        INT_UNSIGNED order_id PK
        VARCHAR(20) order_ref UK
        INT_UNSIGNED user_id FK
        VARCHAR(100) recipient_name
        VARCHAR(15) delivery_phone
        VARCHAR(255) delivery_address
        VARCHAR(80) delivery_city
        VARCHAR(255) delivery_notes
        VARCHAR(30) payment_method
        DECIMAL(10_2) subtotal
        DECIMAL(10_2) delivery_fee
        DECIMAL(10_2) grand_total
        ENUM order_status "Pending..Cancelled"
        DATETIME created_at
        DATETIME updated_at
    }

    order_items {
        INT_UNSIGNED order_item_id PK
        INT_UNSIGNED order_id FK
        INT_UNSIGNED product_id FK
        DECIMAL(10_2) unit_price
        INT_UNSIGNED quantity
        DECIMAL(10_2) line_total
    }
```

---

## 3. Normalisation to Third Normal Form (3NF) & Referential Integrity

1. **First Normal Form (1NF):** Every table has a surrogate unsigned integer Primary Key (`user_id`, `category_id`, `product_id`, `order_id`, `order_item_id`), and all columns store atomic scalar values. Multi-valued product lists inside an order were decomposed into the separate `order_items` table.
2. **Second Normal Form (2NF):** In `order_items`, attributes that depend only on the product (`product_name`, `category_id`, `care_guide`) live in `products`, while attributes that depend only on the order header (`user_id`, `delivery_address`, `order_status`) live in `orders`.
3. **Third Normal Form (3NF) & Controlled Historical Snapshotting:**
   - Transitive dependencies are eliminated: `products` references `category_id` rather than repeating `category_name`; `orders` references `user_id` rather than duplicating the account's login email.
   - **Intentional Historical Snapshot (`unit_price` & `recipient_name`):** `order_items.unit_price` stores the product's price *at the moment the order was placed*. If an administrator later increases the price of a *Red Hybrid Rose Plant* from LKR 850.00 to LKR 950.00 (`UC08`), historical customer invoices (`UC07`) must remain at LKR 850.00. Similarly, `orders.recipient_name` and `delivery_address` record the specific delivery destination for that order.
4. **Referential Integrity & Business Rule Enforcement:**
   - `fk_products_category` (`ON DELETE RESTRICT`): Directly enforces **BR11** — a category containing products cannot be deleted at the database level as well as the PHP application level.
   - `fk_order_items_product` (`ON DELETE RESTRICT`): Directly enforces **BR10** — a product that appears in any historical order cannot be hard-deleted; instead, the administrator sets `is_active = 0` to hide it from the public catalogue while preserving past order records.
   - `fk_order_items_order` (`ON DELETE CASCADE`): Ensures line items are tied strictly to the parent order lifecycle.

---

## 4. Complete Data Dictionary

### 4.1 Table: `users`
| Column Name | Data Type | Null | Key / Constraint | Default | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `user_id` | `INT UNSIGNED` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | — | Unique identifier for each user account. |
| `full_name` | `VARCHAR(100)` | No | — | — | Customer or administrator full name (`UC01`). |
| `email` | `VARCHAR(150)` | No | `UNIQUE` (`uq_users_email`) | — | Login email address; enforces one account per email (`BR13`). |
| `phone` | `VARCHAR(15)` | No | — | — | 10-digit Sri Lankan phone number starting with `0` (`UC01 A5`). |
| `password_hash` | `VARCHAR(255)` | No | — | — | 60-character bcrypt hash generated by PHP `password_hash()` (`FR03`). |
| `role` | `ENUM('customer','admin')` | No | `INDEX` (`idx_users_role`) | `'customer'` | Role for access control (`BR02`, `BR03`, `FR05`, `FR06`). |
| `created_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Timestamp when the account was created. |

### 4.2 Table: `categories`
| Column Name | Data Type | Null | Key / Constraint | Default | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `category_id` | `INT UNSIGNED` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | — | Unique identifier for each product category. |
| `category_name` | `VARCHAR(80)` | No | `UNIQUE` (`uq_categories_name`) | — | Display name (e.g., *Indoor Plants*, *Seedlings*) (`UC09`). |
| `slug` | `VARCHAR(80)` | No | `UNIQUE` (`uq_categories_slug`) | — | URL-safe identifier used in catalogue filter queries (`UC03`). |
| `description` | `VARCHAR(255)` | Yes | — | `NULL` | Short overview of the category. |
| `created_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Timestamp when the category was added. |

### 4.3 Table: `products`
| Column Name | Data Type | Null | Key / Constraint | Default | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `product_id` | `INT UNSIGNED` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | — | Unique identifier for each product (`UC04`, `UC08`). |
| `category_id` | `INT UNSIGNED` | No | `FOREIGN KEY` → `categories(category_id)` (`RESTRICT`) | — | Category classification (`UC03`, `BR11`). |
| `product_name` | `VARCHAR(120)` | No | `INDEX` (`idx_products_name`) | — | Product title searched by keyword (`UC03`). |
| `description` | `TEXT` | Yes | — | `NULL` | Product description; if null/empty, UI displays graceful fallback (`UC04 A3`). |
| `care_guide` | `TEXT` | Yes | — | `NULL` | Watering, sunlight, soil, or maintenance instructions (`UC04`). |
| `price` | `DECIMAL(10,2)` | No | `CHECK (price > 0)` | — | Unit price in Sri Lankan Rupees (LKR) (`D-13`). |
| `stock_qty` | `INT` | No | `CHECK (stock_qty >= 0)` | `0` | Current warehouse units available (`BR07`, `BR08`, `BR14`). |
| `icon_emoji` | `VARCHAR(16)` | No | — | `'🌱'` | Botanical/tool visual icon badge for cards and fallback display. |
| `image_path` | `VARCHAR(255)` | Yes | — | `NULL` | Relative path to uploaded JPG/PNG/WebP image (`uploads/products/...`). |
| `is_active` | `TINYINT(1)` | No | `INDEX` (`idx_products_active_stock`) | `1` | `1` = visible in shop; `0` = soft-deactivated when already ordered (`BR10`). |
| `created_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Record creation timestamp. |
| `updated_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Automatically updated on stock or product edit. |

### 4.4 Table: `orders`
| Column Name | Data Type | Null | Key / Constraint | Default | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `order_id` | `INT UNSIGNED` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | — | Internal numeric primary key for the order. |
| `order_ref` | `VARCHAR(20)` | No | `UNIQUE` (`uq_orders_ref`) | — | Customer-facing reference number (e.g., `#RL-000123`) (`UC06`). |
| `user_id` | `INT UNSIGNED` | No | `FOREIGN KEY` → `users(user_id)` (`RESTRICT`) | — | Customer account that placed the order (`BR15`, `UC07`). |
| `recipient_name` | `VARCHAR(100)` | No | — | — | Delivery recipient name validated on checkout (`UC06`). |
| `delivery_phone` | `VARCHAR(15)` | No | — | — | 10-digit recipient contact number (`UC06`). |
| `delivery_address` | `VARCHAR(255)` | No | — | — | Street address for Cash on Delivery courier (`UC06`). |
| `delivery_city` | `VARCHAR(80)` | No | — | — | Destination city/town (`UC06`). |
| `delivery_notes` | `VARCHAR(255)` | Yes | — | `NULL` | Optional delivery instructions (e.g., gate colour or timing). |
| `payment_method` | `VARCHAR(30)` | No | — | `'Cash on Delivery'` | Payment method (`BR05` – COD only). |
| `subtotal` | `DECIMAL(10,2)` | No | — | — | Sum of all `order_items.line_total` values (`FR12`, `FR14`). |
| `delivery_fee` | `DECIMAL(10,2)` | No | — | `350.00` | Flat islandwide delivery charge (`BR06`, `D-13`). |
| `grand_total` | `DECIMAL(10,2)` | No | — | — | `subtotal + delivery_fee` payable on delivery (`FR12`). |
| `order_status` | `ENUM('Pending','Processing','Dispatched','Delivered','Cancelled')` | No | `INDEX` (`idx_orders_status`) | `'Pending'` | Order lifecycle status governed by transition rule `BR09` (`UC10`). |
| `created_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Date and time when the order was placed. |
| `updated_at` | `DATETIME` | No | — | `CURRENT_TIMESTAMP` | Date and time of latest status change. |

### 4.5 Table: `order_items`
| Column Name | Data Type | Null | Key / Constraint | Default | Description |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `order_item_id` | `INT UNSIGNED` | No | `PRIMARY KEY`, `AUTO_INCREMENT` | — | Unique identifier for each order line item. |
| `order_id` | `INT UNSIGNED` | No | `FOREIGN KEY` → `orders(order_id)` (`CASCADE`) | — | Parent order reference (`UC06`). |
| `product_id` | `INT UNSIGNED` | No | `FOREIGN KEY` → `products(product_id)` (`RESTRICT`) | — | Ordered product (`BR10` prevents hard deletion of ordered products). |
| `unit_price` | `DECIMAL(10,2)` | No | — | — | Historical unit price at the time of ordering (`UC06`). |
| `quantity` | `INT UNSIGNED` | No | `CHECK (quantity >= 1)` | — | Number of units ordered (`BR07`, `BR08`). |
| `line_total` | `DECIMAL(10,2)` | No | — | — | `unit_price * quantity` calculated on the server (`FR12`, `FR14`). |
