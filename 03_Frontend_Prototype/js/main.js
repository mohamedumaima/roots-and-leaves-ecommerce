/* main.js - shared behaviour for the Roots & Leaves front-end prototype.
   PROTOTYPE ONLY: there is no server. The cart and the "logged-in role" are simulated in sessionStorage
   (cleared when the tab closes). Registration data is NEVER stored (see register.js). */

const RL = {
  /* ---------- simulated state ---------- */
  getCart() { try { return JSON.parse(sessionStorage.getItem("rl_cart")) || []; } catch (e) { return []; } },
  saveCart(c) { sessionStorage.setItem("rl_cart", JSON.stringify(c)); RL.updateCartCount(); },
  addToCart(id, qty) {
    const p = RL_PRODUCTS.find(p => p.id === id);
    if (!p || p.stock <= 0) return { ok: false, msg: "Sorry, this product is out of stock." };
    const cart = RL.getCart();
    const line = cart.find(l => l.id === id);
    const newQty = (line ? line.qty : 0) + qty;
    if (newQty > p.stock) return { ok: false, msg: "Only " + p.stock + " of " + p.name + " available." };
    if (line) line.qty = newQty; else cart.push({ id: id, qty: qty });
    RL.saveCart(cart);
    return { ok: true, msg: p.name + " added to your cart." };
  },
  cartCount() { return RL.getCart().reduce((n, l) => n + l.qty, 0); },
  updateCartCount() { document.querySelectorAll("[data-cart-count]").forEach(el => el.textContent = RL.cartCount()); },
  role() { return sessionStorage.getItem("rl_role"); }, // "customer" | "admin" | null (simulated)
  logout() { sessionStorage.removeItem("rl_role"); location.href = "index.html"; },

  /* ---------- UI helpers ---------- */
  say(msg, type) {
    const box = document.getElementById("status");
    if (!box) return;
    box.className = "alert alert-" + (type || "success");
    box.textContent = msg;
    box.hidden = false;
  }
};

/* ---------- header / footer (shared include) ---------- */
function rlRenderHeader() {
  const holder = document.getElementById("site-header");
  if (!holder) return;
  const role = RL.role();
  const page = document.body.dataset.page || "";
  const userLinks = role
    ? (role === "admin" ? '<a href="admin-dashboard.html">Dashboard</a>' : '<a href="orders.html">My Orders</a>') +
      '<span>Hi, ' + (role === "admin" ? "Admin (demo)" : "Customer (demo)") + '</span><button class="link-btn" id="logout-btn" type="button">Log out</button>'
    : '<a href="login.html">Login</a><a href="register.html">Register</a>';
  const nav = [["index.html","Home","home"],["catalogue.html","Shop All","catalogue"],["catalogue.html?category=seedlings","Seedlings","x"],["catalogue.html?category=tools","Tools","x"],["cart.html","Cart","cart"]]
    .map(n => '<li><a href="' + n[0] + '"' + (n[2] === page ? ' aria-current="page"' : '') + '>' + n[1] + '</a></li>').join("");
  holder.innerHTML =
    '<a class="skip-link" href="#main">Skip to main content</a>' +
    '<div class="prototype-banner" role="note">PROTOTYPE – front-end demonstration only. No server, no real accounts, orders or payments. All data is fictional.</div>' +
    '<header class="site-header"><div class="container header-top">' +
      '<a class="logo" href="index.html" aria-label="Roots and Leaves home"><img class="logo-img" src="images/logo.png" alt="Roots &amp; Leaves logo">Roots <span>&amp;</span> Leaves</a>' +
      '<form class="search-form" role="search" action="catalogue.html" method="get">' +
        '<label class="visually-hidden" for="hdr-q">Search products</label>' +
        '<input id="hdr-q" name="q" type="search" placeholder="Search plants, seedlings, tools..." />' +
        '<button type="submit">Go</button></form>' +
      '<div class="user-links">' + userLinks + '<a href="cart.html" aria-label="Shopping cart">🛒 Cart (<span data-cart-count>0</span>)</a></div>' +
    '</div>' +
    '<nav class="nav-bar" aria-label="Main navigation"><div class="container"><button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="main-nav">☰ Menu</button><ul id="main-nav">' + nav + '</ul></div></nav></header>';
  const q = new URLSearchParams(location.search).get("q");
  if (q) document.getElementById("hdr-q").value = q;
  const lo = document.getElementById("logout-btn"); if (lo) lo.addEventListener("click", RL.logout);
  const mt = document.getElementById("menu-toggle");
  mt.addEventListener("click", () => {
    const open = document.getElementById("main-nav").classList.toggle("open");
    mt.setAttribute("aria-expanded", open);
  });
}
function rlRenderFooter() {
  const f = document.getElementById("site-footer");
  if (!f) return;
  f.innerHTML = '<footer class="site-footer"><p><strong>Roots &amp; Leaves Nursery &amp; Agro Equipment</strong> | Cash on Delivery islandwide (flat LKR 350)</p>' +
    '<p>Fresh nursery plants, seedlings, gardening tools and watering equipment delivered across Sri Lanka.</p><p>Support: 077-1234567 | hello@rootsandleaves.lk</p></footer>';
}

/* ---------- page logic ---------- */
const RLPages = {
  home() {
    const grid = document.getElementById("featured");
    RL_PRODUCTS.slice(0, 4).forEach(p => grid.insertAdjacentHTML("beforeend", RLPages.cardHtml(p)));
  },
  cardHtml(p) {
    const s = rlStockInfo(p.stock);
    return '<article class="card product-card"><a class="product-img" href="product.html?id=' + p.id + '"><img src="' + p.img + '" alt="' + p.name + '" loading="lazy"></a>' +
      '<span class="cat">' + rlCategoryName(p.cat) + '</span><h3><a href="product.html?id=' + p.id + '">' + p.name + '</a></h3>' +
      '<span class="price">' + rlFormat(p.price) + '</span><span class="badge ' + s.cls + '">' + s.label + '</span>' +
      (p.stock > 0 ? '<button class="btn" type="button" data-add="' + p.id + '">+ Add to Cart</button>' : '<button class="btn" type="button" disabled>Out of stock</button>') + '</article>';
  },
  product() {
    const id = parseInt(new URLSearchParams(location.search).get("id"), 10);
    const p = RL_PRODUCTS.find(p => p.id === id);
    const box = document.getElementById("product-box");
    if (!p) {  // missing product information (alternative flow)
      box.innerHTML = '<div class="card empty-state"><div class="icon">🥀</div><h2>Product not found</h2><p>This product does not exist or is no longer available.</p><a class="btn" href="catalogue.html">Back to catalogue</a></div>';
      return;
    }
    document.title = p.name + " – Roots & Leaves";
    const s = rlStockInfo(p.stock);
    box.innerHTML =
      '<div class="breadcrumb"><a href="index.html">Home</a> › <a href="catalogue.html">Shop</a> › ' + p.name + '</div>' +
      '<div class="details-layout"><div class="details-img"><img src="' + p.img + '" alt="' + p.name + '"></div><div>' +
      '<p class="muted">' + rlCategoryName(p.cat) + '</p><h1>' + p.name + '</h1><p class="price" style="font-size:1.6rem">' + rlFormat(p.price) + '</p>' +
      '<p><span class="badge ' + s.cls + '">' + s.label + '</span>' + (p.stock > 0 ? ' <span class="muted">' + p.stock + ' available</span>' : '') + '</p>' +
      '<p>' + p.desc + '</p><h2>Care guide</h2><p>' + p.care + '</p>' +
      (p.stock > 0
        ? '<div class="form-group"><label for="qty">Quantity</label><div class="qty"><button type="button" id="q-minus" aria-label="Decrease quantity">−</button><input id="qty" type="number" min="1" max="' + p.stock + '" value="1" /><button type="button" id="q-plus" aria-label="Increase quantity">+</button></div></div>' +
          '<button class="btn" id="add-btn" type="button">🛒 Add to Shopping Cart</button> <a class="btn btn-outline" href="cart.html">View Cart</a>'
        : '<div class="alert alert-error">This product is currently out of stock.</div>') +
      '<div id="status" role="status" hidden style="margin-top:1rem"></div></div></div>';
    if (p.stock > 0) {
      const qty = document.getElementById("qty");
      document.getElementById("q-minus").onclick = () => { qty.value = Math.max(1, (parseInt(qty.value, 10) || 1) - 1); };
      document.getElementById("q-plus").onclick = () => { qty.value = Math.min(p.stock, (parseInt(qty.value, 10) || 1) + 1); };
      document.getElementById("add-btn").onclick = () => {
        const n = parseInt(qty.value, 10);
        if (!n || n < 1) return RL.say("Please enter a quantity of 1 or more.", "error");
        const r = RL.addToCart(p.id, n);
        RL.say(r.msg, r.ok ? "success" : "error");
      };
    }
  },
  cart() {
    const body = document.getElementById("cart-body");
    const render = () => {
      const cart = RL.getCart();
      if (!cart.length) {
        body.innerHTML = '<div class="card empty-state"><div class="icon">🛒</div><h2>Your cart is empty</h2><p>Browse our plants and tools and add something you like.</p><a class="btn" href="catalogue.html">Continue shopping</a></div>';
        return;
      }
      let sub = 0;
      const rows = cart.map(l => {
        const p = RL_PRODUCTS.find(p => p.id === l.id); const line = p.price * l.qty; sub += line;
        return '<tr><td><div class="cart-item-cell"><img class="cart-thumb" src="' + p.img + '" alt="' + p.name + '"><a href="product.html?id=' + p.id + '"><strong>' + p.name + '</strong></a></div></td><td>' + rlFormat(p.price) + '</td>' +
          '<td><label class="visually-hidden" for="q' + p.id + '">Quantity for ' + p.name + '</label><input class="inline-input" id="q' + p.id + '" type="number" min="1" max="' + p.stock + '" value="' + l.qty + '" data-qty="' + p.id + '" /></td>' +
          '<td>' + rlFormat(line) + '</td><td><button class="btn btn-danger btn-small" type="button" data-remove="' + p.id + '">Remove</button></td></tr>';
      }).join("");
      body.innerHTML = '<div id="status" role="status" hidden></div><div class="two-col"><div class="table-wrap"><table><thead><tr><th>Product</th><th>Unit price</th><th>Qty</th><th>Line total</th><th><span class="visually-hidden">Actions</span></th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
        '<aside class="card-surface"><h2>Order summary</h2><div class="summary-row"><span>Subtotal</span><span>' + rlFormat(sub) + '</span></div><div class="summary-row"><span>Delivery (flat)</span><span>' + rlFormat(RL_DELIVERY_FEE) + '</span></div>' +
        '<div class="summary-row summary-total"><span>Grand total</span><span>' + rlFormat(sub + RL_DELIVERY_FEE) + '</span></div><p class="hint">Payment: Cash on Delivery only.</p><a class="btn" href="checkout.html" style="display:block">Proceed to Checkout →</a></aside></div>';
      body.querySelectorAll("[data-remove]").forEach(b => b.onclick = () => { RL.saveCart(RL.getCart().filter(l => l.id !== +b.dataset.remove)); render(); });
      body.querySelectorAll("[data-qty]").forEach(inp => inp.onchange = () => {
        const id = +inp.dataset.qty, p = RL_PRODUCTS.find(p => p.id === id), n = parseInt(inp.value, 10);
        if (!n || n < 1) { RL.say("Quantity must be 1 or more. Use Remove to delete an item.", "error"); inp.value = RL.getCart().find(l => l.id === id).qty; return; }
        if (n > p.stock) { const c = RL.getCart(); c.find(l => l.id === id).qty = p.stock; RL.saveCart(c); render(); RL.say("Only " + p.stock + " of " + p.name + " available – quantity adjusted.", "warning"); return; }
        const c = RL.getCart(); c.find(l => l.id === id).qty = n; RL.saveCart(c); render(); RL.say("Cart updated.", "success");
      });
    };
    render();
  },
  checkout() {
    const cart = RL.getCart();
    const form = document.getElementById("checkout-form");
    const notice = document.getElementById("checkout-gate");
    if (!RL.role()) { notice.hidden = false; }          // login required at checkout (UC06)
    if (!cart.length) { form.hidden = true; notice.hidden = false; notice.className = "alert alert-warning"; notice.innerHTML = 'Your cart is empty. <a href="catalogue.html">Browse products</a> first.'; return; }
    let sub = 0; cart.forEach(l => { sub += RL_PRODUCTS.find(p => p.id === l.id).price * l.qty; });
    document.getElementById("co-sub").textContent = rlFormat(sub);
    document.getElementById("co-fee").textContent = rlFormat(RL_DELIVERY_FEE);
    document.getElementById("co-total").textContent = rlFormat(sub + RL_DELIVERY_FEE);
    document.getElementById("co-btn").textContent = "Confirm & Place Order (" + rlFormat(sub + RL_DELIVERY_FEE) + ")";
    form.addEventListener("submit", e => {
      e.preventDefault();
      if (!RL.role()) { location.href = "login.html"; return; }
      let ok = true;
      form.querySelectorAll("[data-required]").forEach(f => {
        const err = document.getElementById(f.id + "-error"); let msg = "";
        if (!f.value.trim()) msg = f.dataset.required;
        else if (f.type === "tel" && !/^0\d{9}$/.test(f.value.trim())) msg = "Enter a 10-digit phone number, e.g. 0771234567";
        f.setAttribute("aria-invalid", msg ? "true" : "false"); err.textContent = msg; err.hidden = !msg; if (msg) ok = false;
      });
      if (!ok) { form.querySelector('[aria-invalid="true"]').focus(); return; }
      sessionStorage.setItem("rl_last_total", sub + RL_DELIVERY_FEE);
      RL.saveCart([]);                                   // simulated order: nothing sent anywhere
      location.href = "order-confirmation.html";
    });
  },
  confirmation() {
    const t = sessionStorage.getItem("rl_last_total") || 4750;
    document.getElementById("conf-total").textContent = rlFormat(t);
  },
  orders() {
    const gate = document.getElementById("orders-gate"), box = document.getElementById("orders-box");
    if (!RL.role()) { box.hidden = true; gate.hidden = false; return; }
    document.getElementById("orders-body").innerHTML = RL_DEMO_ORDERS.slice(0, 2).map(o =>
      '<tr><td>' + o.ref + '</td><td>' + o.date + '</td><td>' + o.items + '</td><td>' + rlFormat(o.total) + '</td><td><span class="badge status-' + o.status + '">' + o.status + '</span></td></tr>').join("");
  },
  login() {
    const form = document.getElementById("login-form"), err = document.getElementById("login-error");
    form.addEventListener("submit", e => {
      e.preventDefault();
      const email = form.email.value.trim(), pw = form.password.value;
      if (!email || !pw) { err.textContent = "Please enter your email and password"; err.hidden = false; return; }
      /* PROTOTYPE: fixed demo accounts only; nothing is checked against a database */
      if (email === "customer@demo.lk" && pw === "Demo1234") { sessionStorage.setItem("rl_role", "customer"); location.href = "orders.html"; }
      else if (email === "admin@demo.lk" && pw === "Admin1234") { sessionStorage.setItem("rl_role", "admin"); location.href = "admin-dashboard.html"; }
      else { err.textContent = "Email or password is incorrect."; err.hidden = false; form.password.value = ""; }
    });
  },
  admin() {
    if (RL.role() !== "admin") {                         // simulated role-based protection (FR06)
      document.getElementById("admin-content").hidden = true;
      document.getElementById("admin-denied").hidden = false; return;
    }
    const pb = document.getElementById("admin-products-body");
    if (pb) {
      pb.innerHTML = RL_PRODUCTS.map(p => '<tr><td>' + p.icon + ' ' + p.name + '</td><td>' + rlCategoryName(p.cat) + '</td><td>' + rlFormat(p.price) + '</td>' +
        '<td><label class="visually-hidden" for="s' + p.id + '">Stock for ' + p.name + '</label><input class="inline-input" id="s' + p.id + '" type="number" min="0" value="' + p.stock + '" data-stock="' + p.id + '"></td>' +
        '<td><span class="badge badge-in" data-status-badge="' + p.id + '">Active</span></td><td><button class="btn btn-small" type="button" data-save="' + p.id + '">Save stock</button> <button class="btn btn-outline btn-small" type="button" data-toggle="' + p.id + '">Set Inactive</button></td></tr>').join("");
      pb.querySelectorAll("[data-save]").forEach(b => b.onclick = () => {
        const inp = pb.querySelector('[data-stock="' + b.dataset.save + '"]'), v = inp.value.trim();
        if (!/^\d+$/.test(v)) { inp.setAttribute("aria-invalid", "true"); return RL.say("Stock must be a whole number of 0 or more.", "error"); }
        inp.setAttribute("aria-invalid", "false");
        RL.say("PROTOTYPE: stock change simulated only – nothing was saved.", "info");
      });
      pb.querySelectorAll("[data-toggle]").forEach(b => b.onclick = () => {
        const badge = pb.querySelector('[data-status-badge="' + b.dataset.toggle + '"]');
        const inactive = badge.textContent === "Active";
        badge.textContent = inactive ? "Inactive" : "Active";
        b.textContent = inactive ? "Set Active" : "Set Inactive";
        RL.say("PROTOTYPE: product visibility toggle simulated (BR10) – nothing was saved.", "info");
      });
    }
    const pf = document.getElementById("prod-form");
    if (pf) pf.addEventListener("submit", e => {
      e.preventDefault();
      const nm = document.getElementById("p-name"), pr = document.getElementById("p-price");
      const nmErr = document.getElementById("p-name-error"), prErr = document.getElementById("p-price-error");
      const badNm = !nm.value.trim(), badPr = !pr.value.trim() || Number(pr.value) <= 0;
      nm.setAttribute("aria-invalid", badNm); nmErr.hidden = !badNm; nmErr.textContent = "Please enter a product name";
      pr.setAttribute("aria-invalid", badPr); prErr.hidden = !badPr; prErr.textContent = "Price must be a number greater than 0";
      if (!badNm && !badPr) { RL.say("PROTOTYPE: product \"" + nm.value.trim() + "\" would be added (not saved).", "info"); pf.reset(); }
    });
    const ob = document.getElementById("admin-orders-body");
    if (ob) {
      const allowed = { Pending: ["Pending","Processing","Cancelled"], Processing: ["Processing","Dispatched","Cancelled"], Dispatched: ["Dispatched","Delivered"], Delivered: ["Delivered"], Cancelled: ["Cancelled"] };
      ob.innerHTML = RL_DEMO_ORDERS.map((o, i) => '<tr><td>' + o.ref + '</td><td>' + o.customer + '</td><td>' + o.items + '</td><td>' + rlFormat(o.total) + '</td>' +
        '<td><label class="visually-hidden" for="st' + i + '">Status for ' + o.ref + '</label><select id="st' + i + '" data-order="' + i + '" data-current="' + o.status + '">' +
        RL_STATUS_FLOW.map(s => '<option' + (s === o.status ? " selected" : "") + '>' + s + '</option>').join("") + '</select></td>' +
        '<td><button class="btn btn-small" type="button" data-update="' + i + '">Update</button></td></tr>').join("");
      ob.querySelectorAll("[data-update]").forEach(b => b.onclick = () => {
        const sel = ob.querySelector('[data-order="' + b.dataset.update + '"]'), cur = sel.dataset.current, next = sel.value;
        if (!(allowed[cur] || []).includes(next)) {
          sel.value = cur;
          return RL.say("Invalid status transition (" + cur + " → " + next + "). BR09 allows Pending → Processing → Dispatched → Delivered, and Cancelled only from Pending or Processing.", "error");
        }
        RL.say("PROTOTYPE: status change to \"" + next + "\" simulated only – nothing was saved.", "info");
      });
    }
    const cb = document.getElementById("cat-form");
    if (cb) cb.addEventListener("submit", e => {
      e.preventDefault();
      const name = document.getElementById("cat-name"), err = document.getElementById("cat-name-error");
      const bad = !name.value.trim();
      name.setAttribute("aria-invalid", bad); err.hidden = !bad; err.textContent = "Please enter a category name";
      if (!bad) RL.say("PROTOTYPE: category \"" + name.value.trim() + "\" would be added (not saved).", "info");
    });
  }
};

document.addEventListener("DOMContentLoaded", () => {
  if (!document.querySelector('link[rel="icon"]')) {
    const fav = document.createElement("link");
    fav.rel = "icon"; fav.type = "image/png"; fav.href = "images/logo.png";
    document.head.appendChild(fav);
  }
  rlRenderHeader(); rlRenderFooter(); RL.updateCartCount();
  const fn = RLPages[document.body.dataset.page]; if (fn) fn();
  document.addEventListener("click", e => {             // add-to-cart buttons on cards
    const b = e.target.closest("[data-add]"); if (!b) return;
    const r = RL.addToCart(+b.dataset.add, 1); RL.say(r.msg, r.ok ? "success" : "error");
  });
  const lo = document.getElementById("admin-logout"); if (lo) lo.addEventListener("click", RL.logout);
});
