# 9. Local Setup and cPanel Deployment Guide

## 9.1 Local setup (WAMP)
WAMP and WordPress are already installed. Use WordPress 6.3 or newer and PHP 7.4 or newer.
1. Start WAMP (icon green). Open `http://localhost/Apex2026/wp-admin` and sign in.
2. **Appearance > Themes > Add New**, search **Hello Elementor** and install it (do not activate it). This is the lightweight parent theme.
3. **Appearance > Themes > Add New > Upload Theme**, upload `apex-farm-child.zip`, then **Activate**. Activation creates the pages, menus, launch article, front page setting and `/%postname%/` links.
4. **Plugins > Add New > Upload Plugin**, upload `apex-farm-manager.zip`, then **Activate**. It creates the three tables.
5. Open **Apex Farm > Items** and add real items once the owner confirms them.
6. If page links show "Not Found", go to **Settings > Permalinks** and click **Save**.
7. WAMP cannot send email by default. Install **WP Mail SMTP** (or similar), connect it to the farm's Gmail with an app password, and send its test email. Enquiries are saved even when email fails.

## 9.2 Install the helper plugins you will need
- A security plugin (**Wordfence** is active on the live site) for firewall, scan and two-factor.
- A backup plugin (for example **UpdraftPlus**) must be configured for scheduled backups and restore; do not claim backups until a real file list and schedule are verified.
- Use a supported cache plugin (for example **LiteSpeed Cache** on LiteSpeed hosting, or **WP Super Cache**) and an image optimiser (for example **Smush** or **ShortPixel**) when live hosting and tests confirm they are needed.
Only install what you actually use, and delete unused plugins and themes.

## 9.3 Domain and hosting (needs your own approval and payment)
1. Choose a unique domain name and a registrar. Do not buy before you have the client's and your own approval.
2. Buy shared hosting that includes cPanel, MySQL, free SSL and email accounts.
3. In the registrar, set the nameservers given by your host (or add the A record to the host's IP address). Propagation can take up to 48 hours.

## 9.4 cPanel: database, staging, email
1. **MySQL Database Wizard**: create a database and a user with a strong password and give the user all privileges on that database.
2. **Domains** (or Subdomains): create `staging.your-domain`.
3. **Email Accounts**: create two addresses the client has approved (for example `info@` and `orders@`). Open webmail, send a message from one to the other and to an outside address, and reply. Screenshot the real result.

## 9.5 Move the site from local to staging
1. Back up first. In the local WordPress use UpdraftPlus or **All-in-One WP Migration** to export. Or export the database in phpMyAdmin (**Export > Quick > SQL**) and zip the `wp-content` folder.
2. In cPanel **File Manager**, upload WordPress core and `wp-content` to the staging folder (or install WordPress with Softaculous and then import).
3. In phpMyAdmin (cPanel), import the `.sql` file into the new database.
4. Edit `wp-config.php` on the server: database name, user, password and host from step 9.4. Never commit this file.
5. Replace the old address with the new one: use the **Better Search Replace** plugin on the `wp_` tables (dry run first), or WP-CLI `wp search-replace 'http://localhost/folder' 'https://staging.your-domain'`.
6. Visit **Settings > Permalinks** and click Save.
7. Test: all pages, menus, images, the enquiry form (check the inbox and the email), login, and phone layout.

## 9.5b Go live
Repeat 9.5 for the main domain (or point the live domain at the tested files), then test again.

## 9.6 SSL and HTTPS
1. cPanel **SSL/TLS Status**: run AutoSSL (free) or install a certificate.
2. **Settings > General**: set both addresses to `https://...`.
3. Add this at the top of `.htaccess` in the site root:
```
RewriteEngine On
RewriteCond %{HTTPS} !=on
RewriteRule ^(.*)$ https://%{HTTP_HOST}/$1 [L,R=301]
```
4. Add `define( 'FORCE_SSL_ADMIN', true );` to `wp-config.php`.
5. Open the site and look for the padlock. Press F12 > Console and check there are no mixed-content warnings.

## 9.7 File permissions
Folders 755, files 644, `wp-config.php` 600 or 640. Block directory listing by adding `Options -Indexes` to `.htaccess`.

## 9.8 Search Console and sitemap
1. Go to Google Search Console, add your domain as a property, and verify it (DNS TXT record or HTML tag).
2. The sitemap is built into WordPress at `/wp-sitemap.xml`. Submit it under **Sitemaps**.
3. `robots.txt` is served by the plugin and already points to the sitemap. Open `/robots.txt` to check it.
4. **Settings > Reading**: make sure "Discourage search engines" is **unticked** on the live site.

## 9.9 Speed testing
Test the home page with PageSpeed Insights or GTmetrix **before** installing the cache and image plugins, record the real scores, then install them and test again. The theme already ships with images resized to 1600 pixels wide and compressed.

## 9.10 Final checks
Forms, links, images, admin login, phone/tablet/desktop layouts, HTTPS padlock, backups running, examiner account created (delete it after marking), no demo content left, and `Settings > Reading` visible to search engines.

## 9.11 Submission zip
Do not put a raw live database export in a public repository or submission archive: it can contain enquiry details, password hashes, and private settings. If the examiner requires a database, create a separate anonymised export, inspect it for personal data and secrets, and include only that reviewed copy. Keep the raw backup private. Name the submission archive `TABISA_AZIDAH_2025_U_MMU_BCS_01708.zip`.
