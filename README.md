# Majdoors.com — Unified Full-Stack Monolith

Clean, fast e-commerce & skilled workforce booking platform for **Majdoors** (`https://majdoors.com/`), inspired by IBO.com + Blinkit UX.

## Tech Stack
- **Backend & Frontend (Unified Monolith):** PHP 8.2+ single-entry MVC router (`index.php` + `.htaccess`)
- **Database:** MySQL / MariaDB via PDO prepared statements
- **Styling & JS:** Pre-built utility CSS (`assets/css/app.css`) + modular Vanilla ES6 JS (`assets/js/app.js`) — zero Node build step required on Hostinger

## Hostinger Setup (First Time)
1. **Create MySQL Database** in Hostinger hPanel → Databases → MySQL Databases.
2. **Import Schema & Seed Data**: Open phpMyAdmin and import `database/schema_and_seed.sql`.
3. **Create `config/env.php`**: Copy `config/env.example.php` to `config/env.php` inside `public_html/config/` and enter your Hostinger MySQL credentials.
4. **GitHub Auto-Deploy**: In your GitHub repo (`https://github.com/majdoors-co/majdoor`), go to **Settings → Secrets and variables → Actions** and configure:
   - Secrets: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`
   - Variable: `FTP_SERVER_DIR` = `./` (optional; defaults to `./`)

Every push to `main` automatically deploys to Hostinger via `.github/workflows/deploy.yml`.

## Unified Admin Login
The Admin logs in from the **exact same `/login` page** as customers:
- **Email:** `admin@majdoors.com`
- **Default password:** Change immediately by generating a bcrypt hash via PHP:
  ```bash
  php -r "echo password_hash('YourStrongPassword', PASSWORD_BCRYPT) . PHP_EOL;"
  ```
  and updating `users.password_hash` in phpMyAdmin.

Once logged in as `role = 'admin'`, the **Profile Menu** in the top header automatically shows **⚡ Admin Panel** linking to `/admin`.
