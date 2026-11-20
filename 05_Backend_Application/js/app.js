/* app.js - Progressive client-side enhancements for the Roots & Leaves PHP application.
   Unit 09: Web Design and Development (Task 3 – P6)
   Student: M L Umaima (ID: col62825)
   NOTE: The PHP server independently validates all inputs and enforces security boundaries. */

document.addEventListener("DOMContentLoaded", function () {
  // 1. Mobile navigation menu toggle
  const menuBtn = document.getElementById("menu-toggle");
  const mainNav = document.getElementById("main-nav");
  if (menuBtn && mainNav) {
    menuBtn.addEventListener("click", function () {
      const open = mainNav.classList.toggle("open");
      menuBtn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  }

  // 2. Product details quantity +/- buttons
  const qtyInput = document.getElementById("qty");
  const minusBtn = document.getElementById("q-minus");
  const plusBtn = document.getElementById("q-plus");
  if (qtyInput && minusBtn && plusBtn) {
    const maxStock = parseInt(qtyInput.getAttribute("max"), 10) || 99;
    minusBtn.addEventListener("click", function () {
      const cur = parseInt(qtyInput.value, 10) || 1;
      qtyInput.value = Math.max(1, cur - 1);
    });
    plusBtn.addEventListener("click", function () {
      const cur = parseInt(qtyInput.value, 10) || 1;
      qtyInput.value = Math.min(maxStock, cur + 1);
    });
  }

  // 3. Password Show/Hide toggle and live password rule indicator on Register page
  const pwInput = document.getElementById("password");
  const confirmInput = document.getElementById("confirm");
  const togglePw = document.getElementById("toggle-pw");
  if (togglePw && pwInput) {
    togglePw.addEventListener("click", function () {
      const show = pwInput.type === "password";
      pwInput.type = show ? "text" : "password";
      if (confirmInput) confirmInput.type = show ? "text" : "password";
      togglePw.textContent = show ? "Hide" : "Show";
      togglePw.setAttribute("aria-pressed", show ? "true" : "false");
    });
  }

  if (pwInput) {
    const updateRules = function () {
      const v = pwInput.value;
      const checks = {
        length: v.length >= 8,
        letter: /[A-Za-z]/.test(v),
        number: /\d/.test(v)
      };
      document.querySelectorAll("[data-rule]").forEach(function (li) {
        const ok = checks[li.dataset.rule];
        li.dataset.state = !v ? "" : (ok ? "ok" : "bad");
        const icon = li.querySelector(".rule-icon");
        if (icon) icon.textContent = !v ? "○" : (ok ? "✔" : "✖");
      });
    };
    pwInput.addEventListener("input", updateRules);
    updateRules();
  }

  // 4. Confirmation dialogs for destructive actions (delete product/category, cancel order)
  document.querySelectorAll("[data-confirm]").forEach(function (el) {
    el.addEventListener("click", function (e) {
      const msg = el.getAttribute("data-confirm");
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});
