# Task 2 – M2: Registration Validation Video Script (one continuous recording)

**Page to record:** `http://localhost:8080/03_Frontend_Prototype/register.html` (start the server with `python -m http.server 8080` in the project root) or open the file directly.
**Tool:** Windows `Win + G` Game Bar, OBS, or Zoom (share screen). Record **one take**, no cuts. Speak in your own words – the lines below are prompts only. Keep it ~4–5 minutes. Show the **page itself**, not slides. Do not use any real personal details.

Also open DevTools (F12 → Application → Storage) once at the end to prove nothing is stored.

| # | Do this on screen | Say / explain |
|---|---|---|
| 0 | Show the page and the blue notice. Open `js/register.js` briefly in VS Code. | "This is the Roots & Leaves registration prototype. It is HTML for the form, CSS for styling and JavaScript for validation. Nothing is stored." |
| 1 | Click **Create Customer Account** with everything empty. | "Required fields left empty: JavaScript checks each field, stops the submit, shows a summary, red borders and a message beside every field, and moves focus to the first problem." |
| 2 | Type name `Kamal Perera`, email `kamal.gmail.com` (no @). Click away. | "Incorrect email format: my rule requires text, an @, a domain and a dot-ending. The message gives an example." |
| 3 | Fix the email to `kamal@example.com`. | "Correction: the error disappears as soon as the value is valid and the border turns green." |
| 4 | Phone `12345`. | "Additional rule: phone must be 10 digits starting with 0." Then correct to `0771234567`. |
| 5 | Password `abc`. Point at the ✔/✖ checklist. | "Password rules: 8+ characters, one letter, one number. The checklist updates live and the message names only the failed rules." |
| 6 | Password `abcdefgh` (letters only) then `12345678` (numbers only). | "Both fail a different rule; the message changes accordingly." |
| 7 | Password `Garden123`; confirm `Garden124`. | "Confirmation password mismatch: 'Passwords do not match'." Then correct the confirmation to `Garden123`. Use **Show** to reveal both. |
| 8 | Type a name with a digit e.g. `Kamal2` then correct it. | "Another invalid input covered by my rules: names cannot contain digits." |
| 9 | Click **Create Customer Account** with everything valid. | "A valid form shows a demonstration success message only. The form clears and no data is saved." |
| 10 | F12 → Application → Local Storage / Session Storage / Cookies for the site. | "There are no stored name, email or password values – the registration data is never saved anywhere." |
| 11 | Say this explanation to camera/voice. | "Validating an email's **format** only checks that it looks like an address. **Verifying** that it exists needs the server to send an email and the user to click a link – that is outside this project's scope. This client-only prototype also cannot detect duplicate accounts; that will be done by the database in Task 3." |

## Evidence checklist before you stop recording
- [ ] All five required cases shown: empty fields, bad email, bad password, mismatch, an extra rule (phone/name)
- [ ] Each error corrected and the message visibly disappears
- [ ] Final successful submission shown
- [ ] Storage check shown (nothing stored)
- [ ] Email format vs existence explained; duplicate accounts NOT claimed
- [ ] Save as `07_Testing_and_Evidence/Videos/Task2_Registration_Validation.mp4`
