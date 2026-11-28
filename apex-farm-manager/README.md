# Apex Farm Manager (plugin)
Custom plugin for Apex Poultry and Livestock Farm: catalogue, enquiries, SEO and security.
- Tables: `apex_categories` 1-* `apex_items` 1-* `apex_enquiries` (see sql/schema.sql).
- Shortcodes: `[apex_catalog kind="poultry|livestock" type="product|service" filter="yes" featured="yes" limit="6"]`, `[apex_enquiry_form]`, `[apex_contact_details]`.
- Admin: Apex Farm menu (Dashboard, Items, Categories, Enquiries). Admin-only, nonce-protected.
- Install: zip the `apex-farm-manager` folder, Plugins > Add New > Upload, Activate.
