/* register.js - client-side registration validation (PROTOTYPE).
   Rules come from P1_Use_Case_Specifications.md UC01 / BR12:
     - all fields required
     - full name: 2+ characters, letters/spaces/. ' - only
     - email: must match a normal email FORMAT (name@domain.tld)
     - phone: 10 digits starting with 0
     - password: 8+ characters, at least 1 letter and 1 number
     - confirm password: must match password
   IMPORTANT: nothing is stored or sent anywhere - no localStorage, sessionStorage, cookies or server.
   A valid form only shows a demonstration success message.
   Note: checking an email's FORMAT is not the same as VERIFYING that the address exists, and this
   client-only prototype cannot detect duplicate accounts. */

(function () {
  const form = document.getElementById("register-form");
  if (!form) return;
  const success = document.getElementById("success");
  const summary = document.getElementById("error-summary");
  let submitted = false; // live validation starts after the first submit attempt

  const rules = {
    fullname(v) {
      if (!v.trim()) return "Please enter your full name";
      if (v.trim().length < 2) return "Full name must be at least 2 characters";
      if (!/^[A-Za-z][A-Za-z .'-]*$/.test(v.trim())) return "Full name can only contain letters, spaces, . ' and -";
      return "";
    },
    email(v) {
      if (!v.trim()) return "Please enter your email address";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim())) return "Please enter a valid email address, e.g. name@example.com";
      return "";
    },
    phone(v) {
      if (!v.trim()) return "Please enter your phone number";
      if (!/^0\d{9}$/.test(v.trim())) return "Enter a 10-digit phone number, e.g. 0771234567";
      return "";
    },
    password(v) {
      if (!v) return "Please enter a password";
      const missing = [];
      if (v.length < 8) missing.push("at least 8 characters");
      if (!/[A-Za-z]/.test(v)) missing.push("at least one letter");
      if (!/\d/.test(v)) missing.push("at least one number");
      return missing.length ? "Password needs " + missing.join(", ") : "";
    },
    confirm(v) {
      if (!v) return "Please confirm your password";
      if (v !== form.password.value) return "Passwords do not match";
      return "";
    }
  };
  const ids = { fullname: "fullname", email: "email", phone: "phone", password: "password", confirm: "confirm" };

  function setState(name, msg) {
    const input = document.getElementById(ids[name]);
    const err = document.getElementById(ids[name] + "-error");
    input.setAttribute("aria-invalid", msg ? "true" : "false");
    input.dataset.valid = msg ? "false" : (input.value ? "true" : "false");
    err.textContent = msg;
    err.hidden = !msg;
  }
  function checkField(name) { const msg = rules[name](document.getElementById(ids[name]).value); setState(name, msg); return msg; }

  function updatePasswordRules() {
    const v = form.password.value;
    const tests = { length: v.length >= 8, letter: /[A-Za-z]/.test(v), number: /\d/.test(v) };
    document.querySelectorAll("[data-rule]").forEach(li => {
      const ok = tests[li.dataset.rule];
      li.dataset.state = !v ? "" : (ok ? "ok" : "bad");
      li.querySelector(".rule-icon").textContent = !v ? "○" : (ok ? "✔" : "✖");
    });
  }

  form.addEventListener("submit", function (e) {
    e.preventDefault();                       // never submit anywhere
    submitted = true;
    success.hidden = true;
    const errors = [];
    Object.keys(rules).forEach(n => { const m = checkField(n); if (m) errors.push({ n: n, m: m }); });
    if (errors.length) {
      summary.innerHTML = "<strong>Please fix " + errors.length + " problem" + (errors.length > 1 ? "s" : "") + " below:</strong>";
      summary.hidden = false;
      document.getElementById(ids[errors[0].n]).focus();
      return;
    }
    summary.hidden = true;
    success.hidden = false;                   // demonstration message only
    success.focus();
    form.reset();                             // nothing kept anywhere
    updatePasswordRules();
    Object.keys(rules).forEach(n => { const i = document.getElementById(ids[n]); i.removeAttribute("aria-invalid"); delete i.dataset.valid; });
    submitted = false;
  });

  Object.keys(rules).forEach(n => {
    const input = document.getElementById(ids[n]);
    input.addEventListener("input", () => {
      if (n === "password") { updatePasswordRules(); if (submitted && form.confirm.value) checkField("confirm"); }
      if (submitted) checkField(n);           // errors disappear as soon as the field is corrected
    });
    input.addEventListener("blur", () => { if (input.value || submitted) checkField(n); });
  });

  const toggle = document.getElementById("toggle-pw");
  if (toggle) toggle.addEventListener("click", () => {
    const show = form.password.type === "password";
    form.password.type = show ? "text" : "password";
    form.confirm.type = show ? "text" : "password";
    toggle.textContent = show ? "Hide" : "Show";
    toggle.setAttribute("aria-pressed", show);
  });
})();
