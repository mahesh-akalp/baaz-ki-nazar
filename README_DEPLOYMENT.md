# Baaz ki Nazar - Deployment Guide

How to put the website live on a Linux server that is already set up.

1. [Prerequisites](#1-prerequisites): what must be ready before you start
2. [Deployment steps](#2-deployment-steps): do these in order
3. [Check after going live](#3-check-after-going-live)
4. [Updating the live site later](#4-updating-the-live-site-later)
5. [If you use Cloudflare or another proxy](#5-if-you-use-cloudflare-or-another-proxy)
6. [If something goes wrong](#6-if-something-goes-wrong)
7. [Local computer only](#7-local-computer-only)
8. [What was tested](#8-what-was-tested)

This guide does not cover installing the server software. If a prerequisite is missing, install it before you start.

---

## 1. Prerequisites

### What you must have ready

Replace these names in the commands below with your own values.

- [ ] `YOUR_SERVER_IP` and `YOUR_USER`: the server address, and a login that can use `sudo`
- [ ] `YOUR_DOMAIN`: the domain, without `https://`
- [ ] `YOUR_DB_NAME`, `YOUR_DB_USER`, `YOUR_DB_PASSWORD`: an **empty** MySQL database and its user
- [ ] `YOUR_ADMIN_EMAIL`, `YOUR_ADMIN_PASSWORD`: for the first admin login. Use a new password of at least 14 characters
- [ ] Access to the GitHub repository. If it is private, you need a GitHub access token or a deploy key
- [ ] The latest code pushed to `main`

Keep passwords in a password manager. Never write them in this file or commit them to Git.

### What the server must have

Log in with `ssh YOUR_USER@YOUR_SERVER_IP`, then run each check.

| Needed | Command to check | Good result |
|---|---|---|
| PHP 8.2 or newer | `php -v` | 8.2 or higher |
| PHP-FPM | `systemctl list-units 'php*-fpm*'` | One service, `active` |
| Composer 2 | `composer --version` | Version 2 |
| Git | `git --version` | Shows a version |
| Nginx | `systemctl is-active nginx` | `active` |
| Web server user | `id www-data` | Shows the user |
| Empty database | `mysql -u YOUR_DB_USER -p YOUR_DB_NAME -e "SHOW TABLES;"` | No error, no tables |
| Domain points here | `getent ahosts YOUR_DOMAIN` | Shows `YOUR_SERVER_IP` |
| Certbot, if HTTPS is not set up yet | `certbot --version` | Shows a version |
| Internet access | `curl -sI https://github.com \| head -1` | `200` |

Check the PHP extensions with this command. It prints only what is missing, so no output is good:

```bash
for m in ctype curl dom fileinfo gd mbstring openssl pdo_mysql session tokenizer xml zip; do php -m | grep -qix "$m" || echo "Missing: $m"; done
```

This guide uses **PHP 8.3**. If your server has another version, change `8.3` in the commands.

**Not needed:** Node.js, npm, Redis, a queue worker, cron, a mail server and the Kokoro voice service.

---

## 2. Deployment steps

### Step 1. Download the code

```bash
sudo mkdir -p /var/www/baaz-ki-nazar
sudo chown YOUR_USER:www-data /var/www/baaz-ki-nazar
git clone https://github.com/mahesh-akalp/baaz-ki-nazar.git /var/www/baaz-ki-nazar
cd /var/www/baaz-ki-nazar
composer install --no-dev --optimize-autoloader
```

**Keep in mind**
- Use `git clone`. Do not upload your local folder, because it contains your local `.env`, test files and test uploads.
- Run all the next commands inside `/var/www/baaz-ki-nazar`.

### Step 2. Create the `.env` file

```bash
cp .env.hostinger.example .env
php artisan key:generate
nano .env
```

Change these lines:

```env
APP_URL=https://YOUR_DOMAIN

DB_HOST=localhost
DB_DATABASE=YOUR_DB_NAME
DB_USERNAME=YOUR_DB_USER
DB_PASSWORD='YOUR_DB_PASSWORD'

CORS_ALLOWED_ORIGINS=https://YOUR_DOMAIN,https://www.YOUR_DOMAIN
MAIL_FROM_ADDRESS="noreply@YOUR_DOMAIN"
```

Add these lines at the end:

```env
SESSION_SECURE_COOKIE=true

ADMIN_NAME="Administrator"
ADMIN_EMAIL=YOUR_ADMIN_EMAIL
ADMIN_PASSWORD='YOUR_ADMIN_PASSWORD'
```

**Keep in mind**
- `APP_ENV` must stay `production`. This turns off test logins and blocks the demo data.
- `APP_DEBUG` must stay `false`. Otherwise visitors can see private error details.
- `APP_REGISTRATION_ENABLED` must stay `false`. Otherwise anyone can create an account.
- `CACHE_STORE` must stay `database`. The login limit counts wrong passwords there.
- Do not change `APP_KEY` after the site is live.
- Keep the single quotes around the passwords, and do not use a single quote inside a password.

### Step 3. Set the folder permissions

```bash
sudo chown -R YOUR_USER:www-data /var/www/baaz-ki-nazar
sudo chmod 640 .env
sudo chmod -R ug+rwX storage bootstrap/cache
sudo find storage bootstrap/cache -type d -exec chmod g+s {} +
```

**Keep in mind**
- The web server must be able to write to `storage` and `bootstrap/cache`. If it cannot, the site shows a 500 error.
- Never use `chmod 777`.

### Step 4. Create the tables and the first data

```bash
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan db:seed --class=ProductionSeeder --force
```

The seeder adds only necessary data: roles, permissions, categories, basic pages, the homepage SEO setting and your admin login. It adds no news.

Then open `.env` and delete the `ADMIN_PASSWORD` line. It is needed only once.

**Keep in mind**
- Never run `php artisan migrate:fresh` on the server. It deletes the whole database.
- Never run plain `php artisan db:seed` on the server. It is for local demo data only.
- Keep `sudo -u www-data` in these commands. Without it, the site may not be able to write to its own log and cache files.

### Step 5. Connect the uploads folder

```bash
php artisan storage:link
```

Then allow bigger uploads. The admin media page accepts files up to 10 MB, but PHP normally allows only 2 MB:

```bash
printf 'upload_max_filesize = 20M\npost_max_size = 25M\n' | sudo tee /etc/php/8.3/fpm/conf.d/99-baaz.ini
sudo systemctl restart php8.3-fpm
```

### Step 6. Point the domain to the `public` folder

Open the Nginx settings file for your domain, or create `/etc/nginx/sites-available/baaz-ki-nazar`. It should look like this:

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name YOUR_DOMAIN www.YOUR_DOMAIN;

    root /var/www/baaz-ki-nazar/public;
    index index.php;
    charset utf-8;
    client_max_body_size 25M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ ^/index\.php(/|$) {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Block other PHP files and hidden files
    location ~ \.php$ { return 404; }
    location ~ /\.(?!well-known) { deny all; }
}
```

If the file already has HTTPS lines, keep them. Change only the `root`, `client_max_body_size` and `location` parts.

If you created a new file, turn it on:

```bash
sudo ln -s /etc/nginx/sites-available/baaz-ki-nazar /etc/nginx/sites-enabled/
```

Then test and reload:

```bash
sudo nginx -t
sudo systemctl reload nginx
```

**Keep in mind**
- The path must end with `/public`. If it points to the main project folder, private files such as `.env` may be exposed.
- Reload only if `nginx -t` says the test is successful.

### Step 7. Turn on HTTPS

Skip this if `https://YOUR_DOMAIN` already works without a warning.

```bash
sudo certbot --nginx -d YOUR_DOMAIN -d www.YOUR_DOMAIN
sudo certbot renew --dry-run
```

**Keep in mind**
- HTTP must redirect to HTTPS. Admin login does not work on `http://`.
- Do not upload images before HTTPS works. The site saves the full address of each article image, so earlier uploads would keep the wrong address.

### Step 8. Turn on the cache

```bash
sudo -u www-data php artisan optimize
```

**Keep in mind**
- Run this again every time you change `.env`. Until you do, the site uses the old values.

---

## 3. Check after going live

- [ ] `https://YOUR_DOMAIN` opens. It has no news yet.
- [ ] `http://YOUR_DOMAIN` changes to `https://`.
- [ ] `https://YOUR_DOMAIN/.env` does **not** show the file.
- [ ] You can log in at `https://YOUR_DOMAIN/login`.
- [ ] After 6 wrong passwords for the same email, the login page shows the "Too many wrong login attempts" message. Wait 1 minute before you log in again.
- [ ] A test article with an image shows correctly on the homepage. Delete it afterwards.
- [ ] `https://YOUR_DOMAIN/robots.txt` shows the right domain. It always says `baazkinazar.com`, so edit `public/robots.txt` in the project if your domain is different.
- [ ] `ADMIN_PASSWORD` is deleted from `.env`.
- [ ] The first [backup](#take-a-backup) is done, with a copy outside the server.

Then set up the admin panel:

1. **Admin > Users:** add your team. Passwords need at least 14 characters.
2. **Admin > Social Links:** all links start hidden. Check each address, then tick **Active**.
3. **Admin > Pages:** check the text of About Us, Contact Us, Privacy Policy and the others.
4. **Admin > News:** add your articles. News from your local computer does not move to the live site.

---

## 4. Updating the live site later

### Take a backup

Do this before every update, and also regularly:

```bash
cd /var/www/baaz-ki-nazar
mysqldump --no-tablespaces -u YOUR_DB_USER -p YOUR_DB_NAME > ~/baaz-db-$(date +%F-%H%M).sql
tar -czf ~/baaz-uploads-$(date +%F-%H%M).tar.gz storage/app/public
```

### Update the site

Push your changes to `main` first. Then, on the server:

```bash
sudo -u www-data php artisan down
git pull origin main
composer install --no-dev --optimize-autoloader
sudo -u www-data php artisan migrate --force
sudo -u www-data php artisan optimize
sudo systemctl reload php8.3-fpm
sudo -u www-data php artisan up
```

**Keep in mind**
- Visitors see a maintenance page until you run `up`. If a command fails, fix it first.
- Run the `ProductionSeeder` command from Step 4 again only if the update adds new roles, permissions, categories or pages. It keeps your admin panel changes, but it brings back built-in categories and pages that you deleted. To hide one, untick **Active** instead.

---

## 5. If you use Cloudflare or another proxy

Skip this section if visitors connect directly to your server. The Nginx setup in Step 6 does not need it.

A proxy is a service that stands between visitors and your site. With a proxy, the site sees the proxy's address instead of each visitor's address. The login limit counts wrong passwords by address, so **one person's wrong passwords could make everyone wait**. To prevent this, tell the site which proxy to trust.

Make this change on your computer, in `bootstrap/app.php`. Do it before you turn the proxy on.

**1.** Add this line at the top, with the other `use` lines:

```php
use Illuminate\Http\Request;
```

**2.** Find `->withMiddleware(function (Middleware $middleware): void {` and add **one** of these blocks directly below it.

For **Cloudflare**:

```php
        $middleware->trustProxies(
            at: [
                // Cloudflare addresses, from https://www.cloudflare.com/ips/
                '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
                '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
                '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
                '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
                '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
                '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
            ],
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );
```

For a **proxy on the same server**, such as Nginx in front of Apache:

```php
        $middleware->trustProxies(
            at: ['127.0.0.1', '::1'],
            headers: Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO,
        );
```

The proxy on the same server must also send the visitor's address. In Nginx, these lines go next to `proxy_pass`:

```nginx
proxy_set_header Host $host;
proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
proxy_set_header X-Forwarded-Proto $scheme;
```

**3.** Push the change to `main` and update the server with the steps in [section 4](#4-updating-the-live-site-later).

**4.** Test it with two internet connections, such as office Wi-Fi and mobile data. Enter 6 wrong passwords on one. The other must still be able to log in.

**Keep in mind**
- Never use `at: '*'`, which trusts every address, if people can also reach the server directly. Anyone could then send a fake address and get past the login limit.
- If you use both Cloudflare and a proxy on the same server, put both sets of addresses in one `at` list.
- The Cloudflare addresses were copied on 23 December 2026 and can change. Compare them with [cloudflare.com/ips](https://www.cloudflare.com/ips/) when you set this up.
- In Cloudflare, set SSL/TLS to **Full (strict)**.
- With Cloudflare on, the "Domain points here" check in section 1 shows a Cloudflare address, not your server's. This is normal.

---

## 6. If something goes wrong

| Problem | What to do |
|---|---|
| "500" error | Run `sudo tail -n 50 storage/logs/laravel.log` |
| "502 Bad Gateway" | Run `sudo systemctl status php8.3-fpm` |
| "Permission denied" in the log | Repeat Step 3 |
| A change in `.env` does nothing | Repeat Step 8 |
| Images do not open | Run `ls -l public`. `storage` must be a link. If not, repeat Step 5 |
| "413" error, or an upload fails | Check the limits in Steps 5 and 6 |
| Seeder asks for `ADMIN_EMAIL` and `ADMIN_PASSWORD` | Add both to `.env`, run `sudo -u www-data php artisan config:clear`, then run the seeder again |
| Login page keeps coming back | Open the site with `https://` |
| Everyone gets the "Too many wrong login attempts" message | The site may be behind a proxy. See [section 5](#5-if-you-use-cloudflare-or-another-proxy) |

---

## 7. Local computer only

Set your local database details in `.env` after copying it.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Here, `db:seed` adds demo news and demo users. `php artisan migrate:fresh --seed` deletes your local database and starts again.

---

## 8. What was tested

Checked on 23 December 2026.

- **Tested** in a full rehearsal on Windows, with a fresh copy from GitHub, production settings and an empty MySQL (MariaDB) database: package install, tables, seeder (three runs), `storage:link`, `optimize`, public pages in Hindi and English, admin login, creating a user, publishing articles with images, social links, and the update commands. The two backup commands were also tested, with small changes for Windows.
- **Not tested yet**, because they need the real server: the server checks, folder permissions, `sudo -u www-data`, the PHP-FPM settings, Nginx, HTTPS and a real proxy. The two code blocks in section 5 were tested with made-up visitor addresses only.
