# 11. Viva Preparation

## Be ready to demonstrate
1. Front end: menu, responsive layout, catalogue search and filter.
2. Admin: add an item with a photo, edit it, hide it, delete it.
3. Send an enquiry, then open **Apex Farm > Enquiries** and change its status.
4. Show the three tables in phpMyAdmin and the JOIN query.
5. Show a failed login lockout and the HTTPS padlock.

## Questions you should be able to answer
| Question | Short answer |
|---|---|
| Why WordPress? | The owner is non-technical and needs an easy dashboard; the child theme and plugin still show custom code. |
| Why a child theme? | Keeps my changes safe when the parent theme updates. |
| How is data stored? | In three custom tables: `apex_categories`, `apex_items`, `apex_enquiries`. |
| What is the relationship? | One category has many items; one item has many enquiries. Enquiries keep working if an item is deleted (the link is set to empty). |
| Where is the JOIN? | `apex_items_query()` joins items to categories; `apex_enq_list()` left-joins enquiries to items and categories; the dashboard joins and groups to count items per category. |
| How do you stop SQL injection? | Values go through `$wpdb->prepare()`, `$wpdb->insert`, `update`, `delete`. No user input is joined into SQL text. |
| How do you stop XSS? | Every output is escaped with `esc_html`, `esc_attr`, `esc_url` or `esc_textarea`; input is sanitised on the way in. |
| How do you stop CSRF? | Nonces on every form and delete link, plus `current_user_can('manage_options')`. |
| How do you stop spam? | Hidden trap field, a 3 second minimum, 5 per hour limit, nonce and validation. |
| Why `dbDelta`? | It creates or updates tables safely and can run again on update. |
| How does the front end see new data? | Both sides use the same database; the next page load runs a query that finds the new row. |
| What is permanent vs planned? | Be honest: say which items (domain, SSL, scan) you really completed, and show the evidence. |

## Be ready for a fault set by the examiner
Typical faults: wrong database credentials in `wp-config.php`, wrong site URL after migration, permalinks need re-saving, a plugin deactivated, a missing page, or mixed content. Practise reading the error, checking `wp-config.php`, **Settings > General** and **Settings > Permalinks**, and `wp-content/debug.log` (turn on `WP_DEBUG_LOG` locally).
