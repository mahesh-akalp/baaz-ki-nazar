# Adivasi Samachar - Complete Project Setup & Hosting Guide

This package contains the complete, standalone codebase and database for **Adivasi Samachar** (Portal, Admin CMS, and API). It is pre-configured so that you can simply copy and paste the entire directory to your hosting server (Hostinger, cPanel, VPS, or local XAMPP) and run it immediately.

---

## 1. Quick Shared Hosting Deployment (Hostinger / cPanel)

### Step 1: Upload Files
- Upload all files and folders from this folder directly into your website's **`public_html`** directory.
- *(Note: Root `.htaccess` and `index.php` are already included to route domain visitors directly to the application).*

### Step 2: Import the Database
1. Open **phpMyAdmin** in your hosting control panel.
2. Create a database (e.g. `aadivasi_news` or `rajm_news`) with collation `utf8mb4_unicode_ci`.
3. Go to the **Import** tab.
4. Select the file **`latest_database_export.sql`** (included in the root of this project) and click **Import**.

### Step 3: Configure `.env`
Open or edit the **`.env`** file in `public_html` and set your live database credentials:
```env
APP_NAME="Adivasi Samachar"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

That's it! Visit your domain `https://yourdomain.com` in your browser.

---

## 2. Quick Local Setup & Testing (XAMPP / Artisan)

### Option A: Using PHP Built-in Server
1. Import `latest_database_export.sql` into your local MySQL database.
2. Ensure your `.env` database details match your local MySQL setup (e.g. `DB_PORT=3306` or `3307`).
3. Open a terminal in this project directory and run:
   ```bash
   php artisan serve
   ```
4. Visit `http://127.0.0.1:8000` in your browser.

### Option B: Using Apache / XAMPP
1. Move/copy this project folder into your XAMPP `htdocs` directory.
2. Import `latest_database_export.sql` via phpMyAdmin (`http://localhost/phpmyadmin`).
3. Set your database credentials in `.env`.
4. Open `http://localhost/{folder-name}` in your browser.

---

## 3. Editorial & Admin Login

- **Login URL:** `/login`
- **Default Super Admin:** `admin@news.com`
- **Default Editor:** `editor@news.com`
- **Default Reporter:** `reporter@news.com`

---

## 4. Key Pre-Configured Files
- **`index.php` (Root):** Directs incoming HTTP requests to `/public/index.php`.
- **`.htaccess` (Root):** Rewrites all incoming web requests to `/public/` safely while guarding sensitive files (`.env`, `.git`, `.sql`).
- **`latest_database_export.sql`:** Complete SQL dump with all required tables, news articles, categories, and settings.
- **`vendor/`:** Complete composer dependencies are pre-bundled — no `composer install` required on the server.
