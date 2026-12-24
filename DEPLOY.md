# Putting the PHP website live

The site is now PHP + MySQL with an admin panel at `/admin`.
These steps work on any normal PHP hosting (Hostinger, cPanel, etc.) with PHP 8.0+ and MySQL.

## 1. Create the database
In your hosting panel, open **MySQL Databases** and create:
- a database (e.g. `u123_mariangas`)
- a database user with a password
- give that user **All privileges** on the database

Write down the database name, user, password and host (usually `localhost`).

## 2. Upload the files
Upload everything in this folder to `public_html` (the website root), **including**:
- `assets/opt/` (all images and videos the site shows)
- the hidden `.htaccess` files (in the root, `includes/`, `database/`) and `admin/.user.ini`

You do not need to upload `.git/`.

## 3. Create `config.php`
Copy `config.sample.php` to `config.php` on the server and fill in:
- the `db` block from step 1
- the `smtp` block: the Gmail address that sends login codes and its **App Password**
- `admin_emails`: the emails allowed to log in
- `install_key`: any long random text

`config.php` is never committed to GitHub.

## 4. Import the products (one time)
Open in the browser:

    https://YOUR-DOMAIN/install.php?key=YOUR_INSTALL_KEY

It creates the tables and imports all products, installations, videos and company details.
Running it again does nothing, so the data is never overwritten. You can delete `install.php` afterwards.

## 5. Log in
Open `https://YOUR-DOMAIN/admin/`, enter an allowed email, and type the 6-digit code from the email.

## Notes
- Turn on **SSL/HTTPS** for the domain in the hosting panel (free Let's Encrypt).
- Big video uploads depend on the host's limits. `admin/.user.ini` asks for 512 MB; if a host ignores it, raise
  `upload_max_filesize` and `post_max_size` in the panel's PHP settings.
- Old links like `products.html` redirect to `products.php` automatically.
- If the database is ever unreachable, the public site falls back to `database/seed.json` (the catalog at install time),
  so it never shows a blank page.
