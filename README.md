# Apex Poultry and Livestock Farm: WordPress Website

BIT 2103 practical project. Client: Apex Poultry and Livestock Farm, Hima, Kasese, Uganda (owner Ssemaganda Charles, established 2022).

## What is in this repository
| File / Folder | Contents |
|---|---|
| `docs/` | Client engagement pack, handover, security review, evidence checklist, deployment and viva guidance in Markdown |
| `apex-farm-child/` | Child theme: branding, templates, CSS, JS, optimised farm photos, starter pages and launch article |
| `apex-farm-manager/` | Custom plugin: MySQL tables, CRUD admin screens, catalogue, enquiry form, security, SEO |
| `apex-sasoo-wording/` | Small compatibility plugin that corrects legacy public “Croiler(s)” labels to “Sasoo”; included because the live Theme File Editor was not available |
| `docs/` | Complete project documentation pack (Word & Markdown formats), viva preparation, and deployment guides |
| `database/` | Safe schema and instructions; private database exports are intentionally excluded |

## Features
Nine pages, responsive design, product and service catalogue with search and category filter, enquiry form saved to the database and emailed, admin inbox, blog, SEO (meta, Open Graph, schema, sitemap, robots), login limiting, file editing disabled, security headers.

## Requirements
WordPress 6.3 or newer, PHP 7.4 or newer, MySQL 5.7 or newer (or MariaDB), parent theme **Hello Elementor**.

## Install (local WAMP or a server)
1. Install and leave inactive the **Hello Elementor** theme.
2. Zip `apex-farm-child` and upload it under Appearance > Themes, then activate. Starter pages and menus are created.
3. Zip `apex-farm-manager` and upload it under Plugins, then activate. Tables are created.
4. If restoring the current live output, also install and activate `apex-sasoo-wording/apex-sasoo-wording.zip`. It only corrects the legacy gallery/footer labels; remove it after the theme source has been updated with the same wording.
5. Add items under Apex Farm > Items. Set the notification email on the Apex Farm dashboard.
6. Settings > Permalinks > Save.

## Configuration
Enquiry email: **Apex Farm** dashboard. Mail sending: install an SMTP plugin on WAMP. Database tables: `wp_apex_categories`, `wp_apex_items`, `wp_apex_enquiries` (`apex-farm-manager/sql/schema.sql`).

## Deployment
See `docs/09_Setup_and_Deployment.md`.

## Security note
Never commit `wp-config.php`, passwords, keys or database dumps containing real data.

## Source control and submission
Public repository: https://github.com/azidahtabisa-dotcom/apex-poultry-livestock-farm

The repository includes source code, Markdown documentation, schema and export instructions. It intentionally excludes database dumps, WordPress uploads, credentials, and compiled documents that could contain private client information. Keep the signed documentation pack and any reviewed, anonymised submission database in the private submission folder.
