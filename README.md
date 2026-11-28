# Apex Poultry and Livestock Farm: WordPress Website

BIT 2103 practical project. Client: Apex Poultry and Livestock Farm, Hima, Kasese, Uganda (owner Ssemaganda Charles, established 2022).

## What is in this repository
| File / Folder | Contents |
|---|---|
| `Apex_Farm_Documentation_Pack.docx` | Complete client engagement, brief, proposal, quotation, invoice, NDA, handover manual, security report, and evidence portfolio |
| `apex-farm-child/` | Child theme: branding, templates, CSS, JS, optimised farm photos, starter pages and launch article |
| `apex-farm-manager/` | Custom plugin: MySQL tables, CRUD admin screens, catalogue, enquiry form, security, SEO |
| `docs/` | Complete project documentation pack (Word & Markdown formats), viva preparation, and deployment guides |
| `database/` | Exported database ready for migration (`Apex2026.sql` and `Apex2026_database_ready_for_migration.sql`) |

## Features
Nine pages, responsive design, product and service catalogue with search and category filter, enquiry form saved to the database and emailed, admin inbox, blog, SEO (meta, Open Graph, schema, sitemap, robots), login limiting, file editing disabled, security headers.

## Requirements
WordPress 6.3 or newer, PHP 7.4 or newer, MySQL 5.7 or newer (or MariaDB), parent theme **Hello Elementor**.

## Install (local WAMP or a server)
1. Install and leave inactive the **Hello Elementor** theme.
2. Zip `apex-farm-child` and upload it under Appearance > Themes, then activate. Starter pages and menus are created.
3. Zip `apex-farm-manager` and upload it under Plugins, then activate. Tables are created.
4. Add items under Apex Farm > Items. Set the notification email on the Apex Farm dashboard.
5. Settings > Permalinks > Save.

## Configuration
Enquiry email: **Apex Farm** dashboard. Mail sending: install an SMTP plugin on WAMP. Database tables: `wp_apex_categories`, `wp_apex_items`, `wp_apex_enquiries` (`apex-farm-manager/sql/schema.sql`).

## Deployment
See `docs/09_Setup_and_Deployment.md`.

## Security note
Never commit `wp-config.php`, passwords, keys or database dumps containing real data.

## Source control and submission
Keep the WordPress source files, child theme, custom plugin, documentation and export instructions in version control. SQL exports and WordPress uploads are excluded unless an approved, anonymised submission copy is explicitly required.
