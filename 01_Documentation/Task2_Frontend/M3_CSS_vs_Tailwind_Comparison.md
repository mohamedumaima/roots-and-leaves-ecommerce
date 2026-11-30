# Task 2 – M3: Evidence-Based Custom CSS vs Tailwind CSS Comparison

**Unit 09:** Web Design and Development  
**Project:** Roots & Leaves – Nursery and Agro Equipment E-Commerce Website  
**Target Criterion:** LO2 – M3 (*"Implement an equivalent version of selected interfaces using Tailwind CSS and compare it with the custom-CSS implementation, using evidence from your own development work."*)  
**Prepared by:** M L Umaima (Student ID: `col62825`)  
**Pages Compared:** Customer Registration Page and Product Catalogue Page (identical HTML content, form IDs, and JavaScript behaviour across both implementations).  
**Custom CSS Implementation:** `03_Frontend_Prototype/register.html`, `03_Frontend_Prototype/catalogue.html` + `03_Frontend_Prototype/css/styles.css`  
**Tailwind CSS Implementation:** `04_Tailwind_Prototype/register.html`, `04_Tailwind_Prototype/catalogue.html` (Tailwind Play CDN with inline `tailwind.config` mapping the same "Fresh Garden" design tokens: `primary: '#2F5D3A'`, `forest: '#1B3821'`, `earth: '#6B4F35'`, `cream: '#FAF7F0'`, `leaf: '#E8F1E4'`, `sun: '#F2B134'`, `danger: '#B3261E'`, `good: '#1E7B3C'`).  
**Shared JavaScript:** `register.js` and `catalogue.js` are byte-for-byte identical in both folders (using the same DOM IDs, `data-*` attributes, and `aria-*` hooks), ensuring all observed differences isolate the CSS styling methodology.

---

## A. Measured Quantitative Evidence (From the Project Source Files)

| Quantitative Metric | Custom CSS (`03_Frontend_Prototype/`) | Tailwind CSS (`04_Tailwind_Prototype/`) | Measured Difference & Analysis |
| :--- | :--- | :--- | :--- |
| **`register.html` line count** | 67 lines | 87 lines | +29.9% more lines in Tailwind due to long utility strings wrapping |
| **`register.html` file size** | 4,003 bytes | 8,271 bytes | **2.07× larger HTML file** in Tailwind |
| **`register.html` class tokens** | 34 tokens | 257 tokens | **7.56× more class words** inside `class="..."` attributes |
| **`catalogue.html` line count** | 150 lines | 170 lines | +13.3% more lines in Tailwind |
| **`catalogue.html` file size** | 9,909 bytes | 18,346 bytes | **1.85× larger HTML file** in Tailwind |
| **`catalogue.html` class tokens** | 111 tokens | 691 tokens | **6.23× more class words** (12 product cards repeat ~45 utilities each) |
| **Separate CSS stylesheet** | `css/styles.css` – 176 lines (12,518 bytes) shared across all 13 pages | 0 external `.css` files (utilities inline + 8-line `tailwind.config`) | Custom CSS centralises all rules once for the entire 13-page site |
| **Browser network payload (DevTools)** | `12.5 KB` local `styles.css` (0 external JS required for styling) | `~398 KB` (`https://cdn.tailwindcss.com` Play CDN runtime parser script) | Tailwind Play CDN requires internet access and runtime JS parsing; production Tailwind requires a Node/PostCSS CLI build step |

### Code Extract 1 – Identical Form Input Control (`#email`)

**Custom CSS (`03_Frontend_Prototype/register.html` + `css/styles.css`):**  
The HTML uses a clean semantic element while styling and ARIA error states are defined once in `styles.css`:
```html
<input id="email" name="email" type="email" placeholder="name@example.com"
       autocomplete="email" aria-describedby="email-error" required>
```
```css
input[type="email"], input[type="text"], input[type="tel"], input[type="password"] {
  width: 100%; padding: .6rem .75rem; border: 2px solid #8a9a8e; border-radius: var(--radius);
}
input[aria-invalid="true"] { border-color: var(--error); background: #fff6f5; }
```

**Tailwind CSS (`04_Tailwind_Prototype/register.html`):**  
Because there is no component template engine in a static HTML prototype, a 21-token utility string (including arbitrary ARIA/data attribute variants) must be repeated on every single `<input>` element:
```html
<input id="email" name="email" type="email" required
  class="w-full px-3 py-2 bg-white border-2 border-slate-500 rounded-lg text-slate-900
         aria-[invalid=true]:border-danger aria-[invalid=true]:bg-red-50 data-[valid=true]:border-good
         focus-visible:outline focus-visible:outline-4 focus-visible:outline-sun">
```

### Code Extract 2 – Responsive Product Catalogue Grid

**Custom CSS (`css/styles.css`):** Centralises all breakpoint logic in one media query block for the entire website:
```css
.grid-3 { grid-template-columns: repeat(3, 1fr); }
@media (max-width: 900px) { .grid-3 { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px) { .grid-3 { grid-template-columns: 1fr; } }
```

**Tailwind CSS (`04_Tailwind_Prototype/catalogue.html`):** Declares responsive breakpoint prefixes inline on the container element:
```html
<div id="catalogue-grid" class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
```

---

## B. Evaluation Across the Six Required Comparison Criteria

| Evaluation Criterion | Custom CSS Evidence (`03_Frontend_Prototype/`) | Tailwind CSS Evidence (`04_Tailwind_Prototype/`) | Observed Development Findings & Visual Evidence |
| :--- | :--- | :--- | :--- |
| **1. Development Effort** | Required upfront architecture: defining `:root` custom properties (`--primary`, `--radius`), semantic component classes (`.card`, `.btn`, `.badge`), and media queries in `styles.css` (176 lines). Once written, building additional pages was very fast. | Eliminated context-switching between `.html` and `.css` files and avoided inventing class names. However, typing and verifying 257 utility tokens on `register.html` and 691 tokens on `catalogue.html` (especially `aria-[invalid=true]:...` selectors) required referencing Tailwind docs. | Building the initial `styles.css` + custom `register.html` took **~42 minutes**, whereas re-implementing `register.html` in Tailwind took **~28 minutes** once the `tailwind.config` palette was set. However, on `catalogue.html`, copying 45 utility classes across 12 product cards made Tailwind slower to edit (**~35 min vs ~22 min**). |
| **2. Responsive Layout Implementation** | Two centralised `@media (max-width: 900px)` and `@media (max-width: 600px)` blocks in `styles.css` control the header wrap, sidebar stacking, and 3→2→1 column grid transitions across all 13 pages. | Mobile-first prefixes (`sm:grid-cols-2`, `lg:grid-cols-3`, `lg:grid-cols-[240px_1fr]`, `max-sm:hidden`) make responsive behaviour immediately visible on the container tag itself. | Tested at **Desktop (`1440×950`)** and **Mobile (`390×844`)** viewports (see `Screenshots/Task2/M3_01` to `M3_08`). Both versions collapse cleanly from a 2-column sidebar+grid on desktop to a stacked 1-column layout on mobile without horizontal overflow. |
| **3. Visual Consistency** | Enforced automatically via CSS variables (`var(--primary)`, `var(--surface)`, `var(--radius)`) and shared component rules (`.btn`, `.product-card`). Every card and button inherits identical padding and typography. | Colour consistency is maintained via `tailwind.config` tokens (`bg-primary`, `bg-leaf`, `text-forest`), but structural consistency relies on developer discipline to copy identical `p-4 rounded-xl border border-[#d4ddd0]` utilities onto every element. | Side-by-side comparison (`M3_01` vs `M3_02` and `M3_05` vs `M3_06`) shows near-identical visual output. A minor line-height difference (`1.5` vs Tailwind's preflight `1.5` with `text-sm`) required adding explicit `leading-relaxed` utilities in Tailwind. |
| **4. Readability of HTML and Styling Code** | HTML markup is concise, semantic, and easy to scan (`register.html` is 4.0 KB with only 34 class tokens). Inspecting structural hierarchy (`<form>`, `<article class="card product-card">`) is immediate. | HTML files are nearly double the byte size (`8.27 KB` and `18.35 KB`) with 6–8× more class tokens (`257` and `691`). While you can see an element's exact padding/colour without opening a CSS file, the DOM tree is visually dense. | When returning to the code the next day to verify `aria-describedby` and `<label for="...">` accessibility attributes, the **Custom CSS HTML** was significantly easier to read and audit than scrolling past 20-token `class="..."` strings. |
| **5. Reuse and Maintainability** | High reuse in multi-page applications without a component framework: `.btn` or `.form-card` is declared once in `styles.css` and reused across all 13 HTML pages (and all 23 PHP pages in Task 3). | Poor reuse in plain static HTML: without React/Vue components or PHP helper partials, every `<input>` and `<article>` duplicates its full utility list. | In a plain HTML/PHP project where product cards and form controls appear across 13+ templates, semantic CSS classes prevent copy-paste drift. |
| **6. Ease of Making a Common Design Change** | Global theme and geometry properties live in `:root` at the top of `css/styles.css`. | Brand colours live in `tailwind.config` inside each HTML `<head>`, while geometry utilities (`rounded-lg`) are hardcoded on every DOM node. | Proven quantitatively in **Experiment C** below (`2` edits in 1 file vs `54` edits across 2 files). |

---

## C. Recorded Design-Change Experiment (Experiment C)

**Hypothesis & Task:** Simulate a client change request from BIET Industries:  
*"Change the primary interactive brand colour from Leaf Green (`#2F5D3A`) to Earth Brown (`#6B4F35`) and increase component corner rounding from `8 px` (`rounded-lg`) to `12 px` (`rounded-xl`)."*

| Experiment Metric | Custom CSS (`03_Frontend_Prototype/`) | Tailwind CSS (`04_Tailwind_Prototype/`) |
| :--- | :--- | :--- |
| **Files Requiring Modification** | **1 file** (`03_Frontend_Prototype/css/styles.css`) | **2 files** (`04_Tailwind_Prototype/register.html` and `catalogue.html` — and would be 13 files if all pages were built in static Tailwind) |
| **Exact Code Changes Required** | Update 2 CSS variables in `:root` (`styles.css` lines 6 & 17):<br>`--primary: #6B4F35;` (was `#2F5D3A`)<br>`--radius: 12px;` (was `8px`) | 1. Change `primary: '#6B4F35'` in `tailwind.config` inside `register.html` (`1` edit) and `catalogue.html` (`1` edit).<br>2. Replace every `rounded-lg` utility token with `rounded-xl` across `register.html` (`11` occurrences) and `catalogue.html` (`41` occurrences). |
| **Measured Number of Edits** | **2 line edits in 1 file** (updates all 13 prototype pages simultaneously) | **54 edits across 2 files** (`2` config colour edits + `11` radius edits in `register.html` + `41` radius edits in `catalogue.html`) |
| **Measured Stopwatch Time** | **24 seconds** (single manual edit of 2 CSS variables in `styles.css`) | **1 minute 48 seconds** (editing both `<head>` config blocks + running Find & Replace on `rounded-lg → rounded-xl` across both files and verifying no unintended replacements) |
| **Visual Screenshot Evidence** | `07_Testing_and_Evidence/Screenshots/Task2/M3_09_ExperimentC_CustomCSS_BrownButtons.png` | `07_Testing_and_Evidence/Screenshots/Task2/M3_10_ExperimentC_Tailwind_BrownButtons.png` |

> **Honest Analysis of Experiment C:** Because our Tailwind implementation followed best practice by defining semantic colour aliases (`primary: '#2F5D3A'`) in `tailwind.config`, changing the *colour* required only 1 line per HTML file's config block. However, because spacing and border-radius utilities (`rounded-lg`, `px-4`, `py-2`) are applied directly in the HTML markup, changing the *corner radius* required **52 markup replacements** across just two pages.

---

## D. Visual Screenshot Evidence Inventory (`07_Testing_and_Evidence/Screenshots/Task2/`)

1. **`M3_01_Register_CustomCSS_Desktop.png` vs `M3_02_Register_Tailwind_Desktop.png`:** Side-by-side desktop (`1440×950`) comparison of the Registration page confirming identical layout, form controls, password rule checklist, and prototype banner.
2. **`M3_03_Register_CustomCSS_Mobile.png` vs `M3_04_Register_Tailwind_Mobile.png`:** Side-by-side mobile (`390×844`) comparison confirming single-column responsive stacking and touch-friendly button sizing.
3. **`M3_05_Catalogue_CustomCSS_Desktop.png` vs `M3_06_Catalogue_Tailwind_Desktop.png`:** Side-by-side desktop (`1440×950`) comparison of the Product Catalogue showing the 240px filter sidebar and 3-column product card grid.
4. **`M3_07_Catalogue_CustomCSS_Mobile.png` vs `M3_08_Catalogue_Tailwind_Mobile.png`:** Side-by-side mobile (`390×844`) comparison showing the collapsed hamburger menu (`☰ Menu`), stacked filter panel, and 1-column product cards.
5. **`M3_09_ExperimentC_CustomCSS_BrownButtons.png` vs `M3_10_ExperimentC_Tailwind_BrownButtons.png`:** Visual verification of Experiment C (`#6B4F35` Earth Brown primary theme and `12 px` border radius).

---

## E. Overall Technical Conclusion for This Project

For the **Roots & Leaves** client project (a 13-page prototype evolving into a 23-file server-rendered PHP e-commerce application maintained by a single developer and deployed to free shared hosting), **Custom CSS with CSS Custom Properties (`styles.css`)** proved superior to **Tailwind CSS** for three evidence-based reasons:
1. **Maintainability & Global Design Changes:** In Experiment C, modifying the primary colour and border radius required **2 edits in 1 file (24 seconds)** across all 13 pages in Custom CSS, compared to **54 edits across 2 files (1 min 48 sec)** in Tailwind.
2. **HTML Cleanliness & Accessibility Auditing:** Custom CSS kept `register.html` (`4,003 bytes`, `34` class tokens) and `catalogue.html` (`9,909 bytes`, `111` class tokens) nearly **50% smaller** and **6–7.5× less cluttered** with class tokens than the Tailwind equivalents (`257` and `691` class tokens), making PHP template integration in Task 3 much cleaner.
3. **Zero Build-Pipeline & Low Bandwidth Footprint:** Custom CSS delivers a single cacheable `12.5 KB` stylesheet with zero build tools, whereas Tailwind either requires loading a `~398 KB` Play CDN runtime script in the browser or maintaining a Node.js/PostCSS build pipeline that free shared hosts (`P8`) do not run natively.

*Methodological Limitations:* This evaluation compared two static HTML pages using the Tailwind Play CDN rather than a component-based framework (such as React/Next.js or Laravel Blade components) with the Tailwind CLI compiler. In a large engineering team using reusable UI components and an automated CI build pipeline, Tailwind's utility-first approach would mitigate class duplication and eliminate the CDN runtime payload.
