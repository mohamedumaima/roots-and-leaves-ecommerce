/* catalogue.js - keyword search, category filter and "in stock only" filter (client-side, PROTOTYPE).
   Works on static product cards marked with [data-product] so the same script is reused by the
   custom-CSS page and the Tailwind page (needed for a fair comparison). */
document.addEventListener("DOMContentLoaded", function () {
  const cards = Array.from(document.querySelectorAll("[data-product]"));
  if (!cards.length) return;
  const qInput = document.querySelector('input[name="q"]');
  const stockBox = document.getElementById("in-stock");
  const count = document.getElementById("result-count");
  const empty = document.getElementById("no-results");
  const emptyTerm = document.getElementById("no-results-term");
  const params = new URLSearchParams(location.search);

  if (params.get("q") && qInput) qInput.value = params.get("q");
  const wanted = params.get("category");
  if (wanted) { const r = document.querySelector('input[name="category"][value="' + wanted + '"]'); if (r) r.checked = true; }

  function apply() {
    const q = (qInput ? qInput.value : "").trim().toLowerCase();
    const cat = (document.querySelector('input[name="category"]:checked') || {}).value || "all";
    const onlyStock = stockBox && stockBox.checked;
    let shown = 0;
    cards.forEach(c => {
      const text = (c.dataset.name + " " + c.dataset.desc).toLowerCase();
      const ok = (!q || text.includes(q)) && (cat === "all" || c.dataset.category === cat) && (!onlyStock || +c.dataset.stock > 0);
      c.style.display = ok ? "" : "none";
      if (ok) shown++;
    });
    count.textContent = "Showing " + shown + " of " + cards.length + " products";
    empty.hidden = shown !== 0;
    if (emptyTerm) emptyTerm.textContent = q ? "“" + q + "”" : "your filters";
  }

  document.querySelectorAll('input[name="category"], #in-stock').forEach(el => el.addEventListener("change", apply));
  if (qInput) qInput.addEventListener("input", apply);
  const clear = document.getElementById("clear-filters");
  [clear, document.getElementById("clear-filters-2")].forEach(b => b && b.addEventListener("click", () => {
    if (qInput) qInput.value = "";
    document.querySelector('input[name="category"][value="all"]').checked = true;
    if (stockBox) stockBox.checked = false;
    apply();
  }));
  const f = document.getElementById("filter-form");
  if (f) f.addEventListener("submit", e => e.preventDefault());

  /* Standalone fallback (Tailwind page has no main.js): confirm add-to-cart with a message only */
  if (typeof RL === "undefined") {
    document.addEventListener("click", e => {
      const b = e.target.closest("[data-add]"); if (!b) return;
      const s = document.getElementById("status"); s.textContent = b.dataset.addName + " added to cart (prototype demonstration).";
      s.hidden = false;
    });
  }
  apply();
});
