# Task 4 – D2: Critical Evaluation of Usability Testing, Observed User Behaviour & Design Improvements

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Client Scenario:** BIET Industries (Pvt) Ltd  
**Target Criterion:** LO4 – D2 (*"Critically evaluate the importance of usability testing for this application, using observed user behaviour and test evidence to assess its value, limitations and implications for design improvements."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Linked Evidence:** `07_Testing_and_Evidence/Usability_Study/Usability_Participant_Worksheet.md`  

---

## 1. Functional Correctness vs. Usability in E-Commerce

A foundational distinction in software quality assurance is that **functional correctness (verified in Task 4 – P7) does not guarantee usability**. Functional testing confirms that a system satisfies its formal specification when given expected inputs—for example, verifying that `checkout.php` executes a PDO transaction (`TC-26`) or that `register.php` rejects an 8-digit phone number (`TC-05`). By contrast, **usability testing** evaluates whether human users with diverse digital literacy can discover, understand, and complete their real-world goals effectively, efficiently, and without frustration (Krug, 2014; Cooper et al., 2014).

For *Roots & Leaves*, usability testing is particularly critical because the client is migrating existing walk-in and telephone gardening customers—many of whom are non-technical home gardeners browsing on mid-range smartphones—to a self-service Cash on Delivery platform. If a form error message is cryptic or a cart update control is overlooked, a functionally defect-free database query still results in an abandoned order.

---

## 2. Formative Usability Study Procedure

Following Jakob Nielsen's formative usability methodology (which demonstrates that 3–5 participants uncover approximately 70–85% of major interface usability obstacles), a structured think-aloud study was conducted with **four consenting, anonymised participants (`P1–P4`)**:
- **`P1–P3` (Customer Actors):** Completed four end-to-end tasks (`U1`: finding the *Red Hybrid Rose Plant*, verifying care/stock details, and adding 2 units; `U2`: encountering and correcting registration validation errors; `U3`: changing cart quantities and identifying total COD cost; `U4`: completing COD checkout and locating the order in *My Orders*) across Desktop (`1440 px`), Laptop (`1366 px`), and Mobile (`390 px`) viewports.
- **`P4` (Administrator Actor):** Completed administrative inventory and order lifecycle management (`U5`: identifying out-of-stock *Steel Pruning Shears*, restocking to 10 units, and advancing order `#RL-000123` from *Pending* to *Processing*).

All participants provided informed consent, used fictional data only, and were observed silently without researcher coaching (full raw notes in `07_Testing_and_Evidence/Usability_Study/Usability_Participant_Worksheet.md`).

---

## 3. Evaluation of Observed User Behaviour Across the Seven Required Dimensions

### 3.1 Task Completion and Observed Errors
All four participants achieved **100% task completion (`U1–U5`)**, with customer journeys averaging **11.3 minutes** across Tasks `U1–U4` and the admin journey taking **6 minutes**. However, two recurring user-interaction slips were observed despite functional tests passing:
1. **Uncommitted Cart Quantity Edits (`P1`, `P3`):** In `cart.php`, both `P1` and `P3` typed a new quantity (`3`) into the numeric input box and initially looked directly at the Order Summary card expecting the subtotal to recalculate automatically on `change`, taking 2–3 seconds to notice they needed to click the inline **Update** submit button in thePHP server-rendered table.
2. **Phone Number Format Assumption (`P3`):** During Task `U2`, `P3` initially typed spaces inside the phone number (`077 123 4567`), triggering the strict 10-digit regex rejection (`/^0\d{9}$/`) until they removed the spaces.

### 3.2 Navigation Difficulties
- **Desktop Navigation (`P1`, `P3`, `P4`):** Primary navigation performed smoothly. Adding direct top-bar shortcuts (*Indoor Plants, Seedlings, Gardening Tools, Watering Kits*) alongside *Shop All* allowed `P1` to jump straight to indoor plants in one click. For `P4`, the Admin Dashboard's *Low-stock products* table (`admin/dashboard.php`) with a direct **Restock / Edit** link eliminated navigation hunting.
- **Mobile Filter Discovery (`P2`):** On `catalogue.php` at `390 px`, the left category sidebar stacks *above* the product grid. When `P2` selected a category and clicked **Apply Filters**, the page reloaded at the top of the filter form, requiring `P2` to scroll past the radio buttons to see the updated product cards.

### 3.3 Clarity of Validation Messages
Validation feedback was rated the strongest aspect of the interface by all participants:
- **Live Password Rule Checklist (`P1`, `P2`, `P3`):** The three-item checklist (`○/✔/✖ At least 8 characters`, `At least one letter`, `At least one number`) updating in real time eliminated guesswork regarding password rules (`BR12`).
- **Actionable, Non-Destructive Error Recovery (`P3`):** Preserving sticky form inputs (`fullname`, `email`, `phone`) on server-side validation failure (`UC01 A7`) prevented user frustration. Combining red borders (`#B3261E`), warning icons (`⚠`), and explicit examples (*"e.g. 0771234567"*) allowed immediate self-correction without assistance.
- **Admin Lifecycle Clarity (`P4`):** In `admin/orders.php`, labelling disallowed options in the status dropdown with `(restricted by BR09)` made the `Pending → Processing → Dispatched → Delivered` business rule transparent before submission.

### 3.4 Mobile Interaction Problems
Testing with `P2` on a `390 px` mobile viewport exposed two mobile ergonomics issues that desktop inspection missed:
1. **Horizontal Table Scrolling in Cart (`cart.php`):** While `.table-wrap { overflow-x: auto }` prevented page layout breakage (`TC-45`), a 5-column data table on a `390 px` screen required `P2` to swipe horizontally to tap the **Remove** button in column 5.
2. **Touch Target Spacing on Inline Forms:** Inline quantity inputs and small action buttons inside table rows required careful thumb aiming compared to full-width card buttons (`padding: .7rem 1rem`).

### 3.5 Differences Between Developer Expectations and User Behaviour
| Aspect | Developer Expectation During Coding | Actual Observed User Behaviour |
| :--- | :--- | :--- |
| **Cart Quantity Updates (`UC05`)** | Expected users in a server-rendered PHP form to type a quantity and immediately click the adjacent **Update** button. | Users accustomed to modern reactive single-page apps (`P1`) expected the cart total to recalculate automatically when the input lost focus or changed. |
| **Phone Input Formatting (`UC01`, `UC06`)** | Expected users to type 10 continuous digits (`0771234567`) matching the placeholder. | Some users (`P3`) naturally group phone digits with spaces or hyphens (`077-1234567`) for readability. |
| **Order Status Rules (`UC10`)** | Expected administrators to memorise `BR09` from the text paragraph above the table. | `P4` ignored the introductory paragraph and relied on the inline dropdown labels (`(restricted by BR09)`) and flash feedback banner. |

---

## 4. Concrete Design & Code Improvements Made Following Usability Findings

Based directly on the observed evidence from `P1–P4`, three targeted improvements were implemented and verified:

1. **Improvement 1 – Visual Status Clarification in Admin Order Dropdowns (`admin/orders.php`):**
   - *Evidence:* `P4` relied on the form control itself rather than instruction paragraphs to understand which status transitions were valid.
   - *Change Made:* Enhanced `admin/orders.php` so the status `<select>` dynamically appends `(restricted by BR09)` to any option not permitted from the current state by `can_transition_order()`, preventing accidental invalid submissions while keeping server-side validation intact.
2. **Improvement 2 – Explicit Stock Count & Inline Guidance on Cart Rows (`cart.php`):**
   - *Evidence:* Users wanted to know the maximum orderable quantity *before* typing a number that exceeded stock, and needed clearer visual pairing between the quantity box and **Update** button.
   - *Change Made:* Added the live available stock count (`(12 in stock)`) directly beneath each product title in `cart.php`, set the HTML `<input type="number" max="<?= $stock ?>">` ceiling dynamically, and styled `.inline-form` to group the quantity box and **Update** button as a tight visual unit.
3. **Improvement 3 – Sticky Result Summary & Direct "Restock / Edit" Links (`catalogue.php`, `admin/dashboard.php`):**
   - *Evidence:* `P2` needed immediate confirmation of how many products matched a filter on mobile; `P4` wanted 1-click access from the dashboard low-stock widget to the edit form.
   - *Change Made:* Added an `aria-live="polite"` result summary toolbar directly above the product grid (`Showing X of Y active products for keyword "..."`) and linked the dashboard's **Restock / Edit** button directly to `admin/products.php?edit=ID` so the edit form opens immediately at the top of the page.

---

## 5. Critical Evaluation of Limitations & Priorities for Further Testing

### 5.1 Methodological Limitations of This Study
1. **Small Sample Size (`n = 4`) & Convenience Sampling:** While 4 participants effectively identify major interaction bottlenecks (Krug, 2014), a sample of 4 cannot represent the full demographic diversity of Sri Lankan agricultural buyers (e.g., commercial farmers, older Sinhala/Tamil-speaking nursery customers, or users with permanent visual/motor impairments using screen readers such as NVDA or VoiceOver).
2. **Controlled Lab / Demonstration Environment:** Participants tested using pre-populated fictional money (`LKR`) and fictional addresses on a low-latency local connection. In real-world conditions, financial anxiety, slow 3G mobile networks in rural areas, and physical distractions increase error rates.
3. **Short-Term Observation:** Each session lasted 10–15 minutes, meaning long-term learnability and repeat-order workflows over weeks were not measured.

### 5.2 Prioritised Recommendations & Findings Warranting Further Testing
| Priority | Recommended Improvement | Justification & Further Testing Required |
| :---: | :--- | :--- |
| **1 (High)** | **Auto-Submitting Cart Quantity on `change` + Mobile Card Layout for Cart Rows** | *Why:* Directly resolves `P1`'s hesitation with the **Update** button and `P2`'s horizontal table scrolling at `360–390 px`.<br>*Further testing:* A/B usability test on mobile smartphones comparing a stacked card cart layout against the horizontal scrolling table. |
| **2 (Medium)** | **Automatic Whitespace/Hyphen Stripping on Phone Inputs (`preg_replace('/[\s-]+/', '', $phone)`)** | *Why:* Resolves `P3`'s natural habit of typing `077 123 4567` while still enforcing the strict 10-digit `^0\d{9}$` rule on the cleaned string.<br>*Further testing:* Form completion error-rate test across 10+ first-time mobile checkout users. |
| **3 (Medium)** | **Multilingual Labels (English / Sinhala / Tamil) for Plant Names & Care Guides** | *Why:* Local Sri Lankan nursery customers frequently search for plants by local names alongside English botanical names.<br>*Further testing:* Field usability study with real nursery walk-in customers searching for local seedling varieties. |
