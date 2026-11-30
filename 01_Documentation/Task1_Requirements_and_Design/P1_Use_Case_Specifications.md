# Task 1 – P1: Functional Requirements Specification (UC01–UC10)

**Project:** Roots & Leaves – Nursery and Agro Equipment E-commerce Website
**Client scenario:** BIET Industries (Pvt) Ltd – planting nursery and agro equipment store
**Prepared by:** M L Umaima (Student ID: `col62825`)
**Version:** 1.0 – 11/11/2026

---

## 1. Introduction

The client is a nursery and agro equipment store that sells plants, seedlings, gardening tools, watering accessories and other small agricultural equipment. At the moment, enquiries and orders are handled manually, so it is hard for the store to show customers what is in stock, keep stock figures up to date and follow each order from start to finish.

The purpose of this specification is to turn the use case diagram supplied with the brief into clear functional requirements. For each of the ten use cases (UC01–UC10) I have written down the actor, the purpose, the preconditions, the main sequence of steps, the alternative or error sequences, and the expected outcome. These details are needed because the diagram only shows *what* the system does, not the validation rules or the page-to-page steps.

This document is the starting point for the rest of the project. The wireframes, Figma mock-ups, code and test cases will all refer back to the use case IDs and requirement IDs used here, so that every requirement can be traced from design to implementation to testing.

> **Figure 1.1 – Baseline Use Case Diagram (`UC01–UC10`) for the Roots & Leaves System**  
> *(Visual file: `01_Documentation/00_Brief_and_Planning/brief_images/use_case_diagram_UC01-UC10.png`)*

---

## 2. Actors

| Actor | Description | Access |
|---|---|---|
| **Customer** | A member of the public who wants to buy plants or equipment. Before logging in, the customer is treated as a *guest*. | A guest can browse, search, view products and use the cart. A logged-in customer can also place orders and view their own order history. |
| **Administrator** | A member of the store's staff who maintains the online shop. Administrator accounts are created by the system owner, not through public registration. | Can log in to the admin area to manage products, stock, categories and orders. Cannot be created through the public registration form. |

The diagram shows only two actors. I have not added a separate "Guest" actor, because a guest is simply a customer who has not logged in yet. This follows the brief, which says browsing and product details may be available without authentication.

---

## 3. Business rules

These rules came from the brief and from decisions made at the start of the project (see `DECISIONS.md`). They are referred to in the use cases below.

| ID | Rule |
|---|---|
| BR01 | Browsing, searching and viewing product details do not require login. |
| BR02 | Placing an order and viewing order history require a logged-in customer account. |
| BR03 | All administrator pages require a logged-in account with the *administrator* role. |
| BR04 | Guests may add items to the cart. The cart is kept during the visit and is still there after the customer logs in. |
| BR05 | The only payment method is Cash on Delivery (COD). No online payment is taken. |
| BR06 | A flat delivery charge of LKR 350 is added to every order (fictional value). All prices are in Sri Lankan Rupees (LKR). |
| BR07 | A customer cannot order more units than are currently in stock. |
| BR08 | Stock is reduced when an order is placed. If an administrator cancels an order, the stock is added back. |
| BR09 | Order statuses are: Pending → Processing → Dispatched → Delivered. An order can be Cancelled only while it is Pending or Processing. |
| BR10 | A product that appears in any order cannot be deleted; it can only be set to *Inactive*, which hides it from the shop. |
| BR11 | A category that still contains products cannot be deleted. |
| BR12 | Passwords must be at least 8 characters long and contain at least one letter and at least one number. |
| BR13 | Each email address can be used for only one account. |
| BR14 | A product is shown as *In stock* when stock is above 5, *Low stock* when stock is between 1 and 5, and *Out of stock* when stock is 0. |
| BR15 | A customer can only see their own orders. |

---

## 4. Functional requirements summary

| Req. ID | Requirement | Use case |
|---|---|---|
| FR01 | The system shall let a visitor create a customer account using full name, email, phone number, password and password confirmation. | UC01 |
| FR02 | The system shall validate registration input on the client side (prototype) and on the server side (final application). | UC01 |
| FR03 | The system shall store passwords only as secure hashes. | UC01, UC02 |
| FR04 | The system shall let customers and administrators log in with email and password, and log out. | UC02 |
| FR05 | The system shall send each user to the correct area after login (customer → shop, administrator → dashboard). | UC02 |
| FR06 | The system shall block guests and customers from administrator pages. | UC02, UC08–UC10 |
| FR07 | The system shall show all active products with image, name, price and availability. | UC03 |
| FR08 | The system shall let customers search products by keyword and filter them by category. | UC03 |
| FR09 | The system shall show a clear message when no products match a search or filter. | UC03 |
| FR10 | The system shall show a product details page with image, name, category, description, price and availability. | UC04 |
| FR11 | The system shall let customers add products to the cart, change quantities and remove items. | UC05 |
| FR12 | The system shall calculate line totals, subtotal, delivery charge and grand total. | UC05, UC06 |
| FR13 | The system shall let a logged-in customer place an order with delivery details and Cash on Delivery. | UC06 |
| FR14 | The system shall re-check stock and recalculate totals on the server before saving an order. | UC06 |
| FR15 | The system shall save each order and its order items, reduce stock and show an order confirmation. | UC06 |
| FR16 | The system shall let a customer view a list of their own orders and the details of each one. | UC07 |
| FR17 | The system shall let an administrator add, edit, deactivate and delete products. | UC08 |
| FR18 | The system shall let an administrator update stock levels. | UC08 |
| FR19 | The system shall let an administrator add, rename and delete categories. | UC09 |
| FR20 | The system shall let an administrator view all orders, filter them by status and view order details. | UC10 |
| FR21 | The system shall let an administrator change an order's status following BR09. | UC10 |
| FR22 | The system shall show an administrator dashboard with key figures (total products, low-stock products, pending orders, total orders). | UC08, UC10 |

---

## 5. Use case specifications

### UC01 – Register account

| Field | Detail |
|---|---|
| **Actor** | Customer (guest) |
| **Purpose** | To create a customer account so the customer can place orders and view their order history later. |
| **Preconditions** | The visitor is not logged in. The registration page is available. |
| **Related requirements / rules** | FR01, FR02, FR03 · BR12, BR13 |

**Main sequence**
1. The customer clicks **Register** in the navigation bar.
2. The system shows the registration form: full name, email address, phone number, password and confirm password. The password rules are shown under the password field.
3. The customer fills in all fields and clicks **Create account**.
4. The system checks that every field is filled in, the email address has a valid format, the phone number is a valid 10-digit number starting with 0, the password follows BR12, and the two passwords match.
5. The system checks that the email address is not already registered (final application only).
6. The system saves the new account with the *customer* role and a hashed password.
7. The system shows a success message and a link to the login page.

**Alternative / error sequences**
- **A1 – Empty fields:** at step 4, if any required field is empty, the form is not submitted. Each empty field is highlighted and a message such as "Please enter your full name" appears beside it.
- **A2 – Invalid email format:** if the email does not match a normal email format (for example `kamal.gmail.com`), the message "Please enter a valid email address, e.g. name@example.com" is shown.
- **A3 – Password does not meet the rules:** if the password is shorter than 8 characters or has no letter or no number, the message lists which rule failed.
- **A4 – Passwords do not match:** the message "Passwords do not match" is shown under the confirm password field.
- **A5 – Invalid phone number:** if the phone number is not 10 digits starting with 0, the message "Enter a 10-digit phone number, e.g. 0771234567" is shown.
- **A6 – Email already registered (final application only):** at step 5 the system shows "An account with this email already exists. Please log in instead." No new account is created.
- **A7 – Correction:** in every error case the customer's other entries stay in the form (except passwords in the final application), so they only need to fix the field with the error. The message disappears once the field is corrected.

**Expected outcome**
A new customer account exists in the database with a hashed password and the *customer* role, and the customer can now log in. If validation fails, no account is created and the customer is told exactly what to fix.

> **Prototype note (Task 2):** In the client-side prototype, a valid form only shows a demonstration success message. Nothing is saved to a database or to browser storage, and duplicate emails cannot be detected, because there is no server. Checking an email's *format* is not the same as checking that the email address actually *exists*; the system does not check that the address exists.

---

### UC02 – Log in / log out

| Field | Detail |
|---|---|
| **Actor** | Customer, Administrator |
| **Purpose** | To confirm the user's identity so they can use the features allowed for their role, and to end the session safely when they finish. |
| **Preconditions** | **Log in:** the user has an account and is not logged in. **Log out:** the user is logged in. |
| **Related requirements / rules** | FR03, FR04, FR05, FR06 · BR02, BR03 |

**Main sequence – log in**
1. The user clicks **Log in**.
2. The system shows the login form with email and password fields.
3. The user enters their email and password and clicks **Log in**.
4. The system finds the account by email and checks the password against the stored hash.
5. The system starts a new session and records the user's ID and role.
6. A customer is taken back to the page they came from (for example, the checkout) or to the home page. An administrator is taken to the admin dashboard.
7. The navigation bar now shows the user's name, **My Orders** (customer) or **Dashboard** (administrator), and **Log out**.

**Main sequence – log out**
1. The user clicks **Log out**.
2. The system ends the session and removes the session data.
3. The system shows the home page with the message "You have been logged out."

**Alternative / error sequences**
- **A1 – Empty fields:** the message "Please enter your email and password" is shown.
- **A2 – Wrong email or password:** the system shows "Email or password is incorrect." The same message is used in both cases so that an attacker cannot find out which email addresses are registered.
- **A3 – Protected page while logged out:** if a guest opens a page that needs login (for example, checkout or My Orders), the system sends them to the login page with the message "Please log in to continue", and returns them to that page after login.
- **A4 – Customer opens an admin page:** the system refuses access and shows "You do not have permission to view this page." No admin data is shown.

**Expected outcome**
After logging in, the user can use only the features allowed for their role. After logging out, the session has ended and protected pages can no longer be opened without logging in again.

---

### UC03 – Browse, search and filter products

| Field | Detail |
|---|---|
| **Actor** | Customer (guest or logged in) |
| **Purpose** | To find suitable plants or equipment quickly. |
| **Preconditions** | None. Login is not required (BR01). |
| **Related requirements / rules** | FR07, FR08, FR09 · BR01, BR14 |

**Main sequence**
1. The customer opens the home page or clicks **Shop**.
2. The system shows the product catalogue as cards. Each card shows the product image, name, category, price in LKR and availability (In stock / Low stock / Out of stock).
3. The customer types a keyword (for example "rose" or "hose") in the search box and presses **Search**.
4. The system shows the active products whose name or description contains the keyword, together with the number of results.
5. The customer selects a category (for example "Seedlings" or "Watering Equipment").
6. The system narrows the results to products in that category. The search keyword and selected category stay visible so the customer knows what is applied.
7. The customer clicks a product to view its details (continues in UC04).

**Alternative / error sequences**
- **A1 – No results:** if nothing matches, the system shows "No products found for '[keyword]'" with suggestions (check spelling, try another category) and a **Clear filters** link.
- **A2 – Empty search:** if the customer searches with an empty box, all active products are shown.
- **A3 – Special characters:** if the keyword contains symbols such as `<`, `'` or `%`, they are treated as normal text. They cannot break the page or the database query.
- **A4 – Inactive products:** products set to *Inactive* by the administrator never appear in the results.

**Expected outcome**
The customer sees an accurate list of products that matches their keyword and/or category, or a clear no-results message that helps them try again.

---

### UC04 – View product details

| Field | Detail |
|---|---|
| **Actor** | Customer (guest or logged in) |
| **Purpose** | To see enough information about a product to decide whether to buy it. |
| **Preconditions** | The product exists and is active. |
| **Related requirements / rules** | FR10 · BR01, BR07, BR14 |

**Main sequence**
1. The customer clicks a product card in the catalogue.
2. The system shows the product details page: large image, name, category, description, price in LKR, availability and number of units available.
3. The customer chooses a quantity (default 1, maximum equal to the stock available).
4. The customer clicks **Add to cart** (continues in UC05).

**Alternative / error sequences**
- **A1 – Out of stock:** the availability shows "Out of stock", and the quantity box and **Add to cart** button are disabled.
- **A2 – Product not found or inactive:** if the product ID in the address is wrong or the product is inactive, the system shows "Sorry, this product is not available" with a link back to the shop.
- **A3 – Missing product information:** if the product has no image, a placeholder image is shown. If it has no description, the text "Description not available yet – please contact the store for details" is shown, so the page layout does not break.

**Expected outcome**
The customer can see the product's price and availability clearly and can add it to the cart if it is in stock.

---

### UC05 – Manage shopping cart

| Field | Detail |
|---|---|
| **Actor** | Customer (guest or logged in) |
| **Purpose** | To collect the products the customer wants and adjust them before checkout. |
| **Preconditions** | For adding an item: the product is active and in stock. |
| **Related requirements / rules** | FR11, FR12 · BR04, BR06, BR07 |

**Main sequence**
1. The customer clicks **Add to cart** on a product card or the product details page.
2. The system adds the product to the cart (or increases the quantity if it is already there) and shows "Added to cart". The cart counter in the header updates.
3. The customer clicks the **Cart** icon.
4. The system shows each item with image, name, unit price, quantity and line total, followed by the subtotal, delivery charge (LKR 350) and grand total.
5. The customer changes a quantity and clicks **Update**. The system recalculates the totals.
6. The customer clicks **Remove** on an item. The system removes it and recalculates the totals.
7. The customer clicks **Proceed to checkout** (continues in UC06).

**Alternative / error sequences**
- **A1 – Empty cart:** if the cart has no items, the system shows "Your cart is empty" with a **Continue shopping** button, and the checkout button is not available.
- **A2 – Quantity higher than stock:** the system does not accept the change and shows "Only [n] available". The quantity is set to the available amount.
- **A3 – Invalid quantity:** if the quantity is 0, negative, a decimal or not a number, the change is rejected with "Please enter a whole number of 1 or more". (To delete an item, the customer uses **Remove**.)
- **A4 – Stock changed since adding:** if a product in the cart has become out of stock or inactive, the cart shows a warning on that item and the customer must remove it before checkout.

**Expected outcome**
The cart holds the correct products and quantities, all within available stock, and shows correct totals.

---

### UC06 – Place order (cash on delivery)

| Field | Detail |
|---|---|
| **Actor** | Customer (logged in) |
| **Purpose** | To submit an order for the items in the cart, to be paid in cash when delivered. |
| **Preconditions** | The customer is logged in (BR02). The cart contains at least one item. |
| **Related requirements / rules** | FR12, FR13, FR14, FR15 · BR02, BR05, BR06, BR07, BR08 |

**Main sequence**
1. The customer clicks **Proceed to checkout** from the cart.
2. The system shows the checkout page with an order summary and a delivery form: recipient name, phone number, delivery address, city and optional delivery notes. Name and phone are filled in from the customer's account.
3. The system shows **Cash on Delivery** as the payment method.
4. The customer checks the details and clicks **Place order**.
5. The system validates the delivery details, checks that every item is still active and in stock, and recalculates all prices and totals on the server.
6. The system saves the order with status *Pending*, saves one order item per product (with the price at the time of ordering), and reduces the stock of each product. These steps are saved together, so either all of them happen or none do.
7. The system empties the cart and shows the order confirmation page with the order number, items, total to pay on delivery and status.

**Alternative / error sequences**
- **A1 – Not logged in:** the system sends the customer to the login page and returns them to the checkout after login. The cart is kept (BR04).
- **A2 – Empty cart:** if the cart is empty, the system sends the customer back to the cart page with "Your cart is empty".
- **A3 – Missing or invalid delivery details:** the order is not placed. Each problem field shows a message (for example "Please enter your delivery address").
- **A4 – Stock no longer available:** if another customer has bought the stock in the meantime, the order is not placed. The system names the product and the quantity still available, and returns the customer to the cart to adjust it.
- **A5 – System error while saving:** nothing is saved and the stock is not changed. The customer sees "Sorry, we could not place your order. Please try again."

**Expected outcome**
A new order with status *Pending* and its order items are saved in the database, stock is reduced, the cart is empty, and the customer sees a confirmation with their order number.

> **Prototype note (Task 2):** order submission is simulated and labelled as a prototype; no order is saved.

---

### UC07 – View own orders

| Field | Detail |
|---|---|
| **Actor** | Customer (logged in) |
| **Purpose** | To check past orders and the current status of each one. |
| **Preconditions** | The customer is logged in. |
| **Related requirements / rules** | FR16 · BR02, BR15 |

**Main sequence**
1. The customer clicks **My Orders**.
2. The system shows a list of the customer's orders, newest first, with order number, date, number of items, total and status.
3. The customer clicks **View** on an order.
4. The system shows the order details: items, quantities, unit prices, line totals, delivery charge, grand total, delivery address and status.

**Alternative / error sequences**
- **A1 – No orders yet:** the system shows "You have not placed any orders yet" with a **Start shopping** button.
- **A2 – Another customer's order:** if the customer changes the order number in the address bar to an order that is not theirs, the system shows "Order not found". It does not show the other customer's details or confirm that the order exists.
- **A3 – Not logged in:** the system sends the user to the login page (UC02 A3).

**Expected outcome**
The customer sees an accurate list and details of their own orders only.

---

### UC08 – Manage products and stock

| Field | Detail |
|---|---|
| **Actor** | Administrator |
| **Purpose** | To keep the product list, prices and stock levels in the shop accurate. |
| **Preconditions** | The administrator is logged in (BR03). At least one category exists (needed to add a product). |
| **Related requirements / rules** | FR06, FR17, FR18, FR22 · BR03, BR10, BR14 |

**Main sequence**
1. The administrator logs in and sees the **Dashboard** with total products, low-stock products, pending orders and total orders.
2. The administrator clicks **Products**. The system shows a table of all products (active and inactive) with image, name, category, price, stock and status, plus a search box.
3. **Add:** the administrator clicks **Add product**, fills in name, category, description, price, stock quantity, image and status, and clicks **Save**. The system validates the data, saves the product and shows "Product added".
4. **Edit:** the administrator clicks **Edit** on a product, changes the details and clicks **Save**. The system validates and saves the changes and shows "Product updated".
5. **Update stock:** the administrator enters a new stock quantity in the product table and clicks **Update stock**. The system saves it, and the availability shown to customers changes straight away.
6. **Remove:** the administrator clicks **Delete** on a product. The system asks for confirmation, then deletes it (if it has never been ordered) and shows "Product deleted".

**Alternative / error sequences**
- **A1 – Invalid product data:** if the name is empty, the price is not a number greater than 0, the stock is not a whole number of 0 or more, or no category is selected, the product is not saved and each problem is explained beside its field.
- **A2 – Invalid image:** if the file is not JPG, PNG or WebP, or is larger than 2 MB, the system shows "Please upload a JPG, PNG or WebP image up to 2 MB". If no image is uploaded, the placeholder image is used.
- **A3 – Product already ordered:** if the product appears in any order, it cannot be deleted. The system shows "This product is part of existing orders and cannot be deleted. Set it to Inactive to hide it from the shop." (BR10)
- **A4 – Delete cancelled:** if the administrator cancels the confirmation, nothing changes.
- **A5 – Not an administrator:** a guest or customer trying to open these pages is refused (UC02 A3/A4).

**Expected outcome**
Product details and stock levels in the database are updated, and the changes appear immediately in the customer-facing shop.

---

### UC09 – Manage product categories

| Field | Detail |
|---|---|
| **Actor** | Administrator |
| **Purpose** | To organise products into groups so customers can filter them easily. |
| **Preconditions** | The administrator is logged in (BR03). |
| **Related requirements / rules** | FR06, FR19 · BR03, BR11 |

**Main sequence**
1. The administrator clicks **Categories**.
2. The system lists all categories with the number of products in each.
3. **Add:** the administrator enters a category name (for example "Fertilisers") and clicks **Add**. The system saves it and shows "Category added".
4. **Rename:** the administrator clicks **Edit**, changes the name and clicks **Save**. The system shows "Category updated".
5. **Delete:** the administrator clicks **Delete** on a category with no products and confirms. The system deletes it and shows "Category deleted".
6. The category list in the customer shop filter updates straight away.

**Alternative / error sequences**
- **A1 – Empty name:** "Please enter a category name."
- **A2 – Duplicate name:** "A category with this name already exists."
- **A3 – Category still has products:** the system refuses to delete it and shows "Move or remove the [n] products in this category before deleting it." (BR11)
- **A4 – Not an administrator:** access refused (UC02 A4).

**Expected outcome**
The category list is up to date, and every product still belongs to a valid category.

---

### UC10 – View and update order status

| Field | Detail |
|---|---|
| **Actor** | Administrator |
| **Purpose** | To track customer orders and keep their status up to date so customers know the progress of their order. |
| **Preconditions** | The administrator is logged in (BR03). At least one order exists. |
| **Related requirements / rules** | FR06, FR20, FR21, FR22 · BR03, BR08, BR09 |

**Main sequence**
1. The administrator clicks **Orders**.
2. The system shows all orders, newest first, with order number, customer name, date, total and status. The administrator can filter by status (for example only *Pending*).
3. The administrator clicks **View** on an order.
4. The system shows the customer's name, phone number, delivery address, delivery notes, the items ordered, the totals and the current status.
5. The administrator selects a new status (for example *Pending → Processing*) and clicks **Update status**.
6. The system checks that the change is allowed (BR09), saves it and shows "Order status updated". The customer sees the new status in **My Orders**.

**Alternative / error sequences**
- **A1 – Change not allowed:** if the change breaks BR09 (for example *Delivered → Pending*, or cancelling a *Dispatched* order), the system refuses it and explains why.
- **A2 – Cancelling an order:** when an order is set to *Cancelled*, the system asks for confirmation and then adds the ordered quantities back to stock (BR08).
- **A3 – No orders:** the system shows "There are no orders yet." If a filter has no matches, it shows "No orders with status [status]."
- **A4 – Order not found:** if the order ID in the address is wrong, the system shows "Order not found".
- **A5 – Not an administrator:** access refused (UC02 A4).

**Expected outcome**
The order's new status is saved in the database and shown to both the administrator and the customer. Stock is restored if the order was cancelled.

---

## 6. Non-functional requirements

These are not use cases, but they affect the design and testing of every page.

| ID | Requirement |
|---|---|
| NFR01 – Responsive | Pages must work on mobile (from 360 px wide), tablet and desktop screens. |
| NFR02 – Accessibility | Text must have enough colour contrast (WCAG 2.2 AA), every form field must have a visible label, error messages must be text (not colour alone), and all functions must be usable with a keyboard. |
| NFR03 – Security | Passwords hashed; parameterised (prepared) SQL queries; output escaped to prevent cross-site scripting; server-side validation of all input; session ID renewed at login; admin pages checked on the server. |
| NFR04 – Usability | Clear navigation, consistent layout and helpful feedback messages after every action. |
| NFR05 – Compatibility | Tested in recent versions of Google Chrome, Microsoft Edge and Mozilla Firefox. |
| NFR06 – Hosting | The application must run on a free PHP and MySQL-compatible hosting service. |

---

## 7. Scope limits

The following are outside the scope agreed in the brief: online payment processing, delivery-service integration and automated email notifications. All customer details and products used in this project are fictional demonstration data.
