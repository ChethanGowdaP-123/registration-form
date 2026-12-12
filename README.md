# Assignment 2 – Online Registration Form (BCSL504)

**Files**
- `index.html` – registration form (text, date, radio, checkbox, select, textarea, password)
- `css/style.css` – styling for the form and the result page
- `js/validate.js` – jQuery live validation, password strength meter, input masking
- `submit.php` – server-side validation and sanitising (`htmlspecialchars`); shows the submitted details in a styled table

## IMPORTANT: GitHub Pages cannot run PHP
GitHub Pages only serves static files (HTML/CSS/JS). Keep the **code on GitHub** and
**host the running app on a free PHP host**:

### Option A – InfinityFree (free PHP hosting)
1. Sign up at https://www.infinityfree.com and create a free account/subdomain.
2. Open **File Manager → htdocs**, delete the default file, and upload `index.html`, `submit.php`, `css/`, `js/`.
3. Open `https://<yoursub>.infinityfreeapp.com`, which is your live link.

### Option B – Render / Railway (deploy straight from GitHub)
Push the folder to a GitHub repo, then create a new web service from that repo using a PHP/Docker runtime.

### Upload the code to GitHub (for the "hosted on GitHub" requirement)
Create a new repo, then use **Add file → Upload files**, upload this folder, and commit. Show this repo link along with the live PHP link.

## Run locally (backup for demo day)
- **XAMPP:** copy the folder into `C:\xampp\htdocs\registration`, start Apache, and open `http://localhost/registration/`
- **Or with PHP installed:** run `php -S localhost:8000` inside the folder, then open `http://localhost:8000`

## Viva points
- Client-side validation (jQuery) gives instant feedback; server-side validation (PHP) is still needed because JS can be bypassed.
- `$_POST` is used because the form method is POST (data is not shown in the URL).
- `htmlspecialchars()` prevents XSS when echoing user input.
- `skills[]` sends the checkboxes to PHP as an array.
- The password is never displayed; only masked dots are shown.
