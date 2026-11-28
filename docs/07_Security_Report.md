# 7. Security Report

Fill each row only when you have really done the step. Attach dated screenshots to the evidence portfolio and write the figure number in the last column.

| # | Control | How it is done | Built into the plugin | Done on live site | Date | Evidence |
|---|---|---|---|---|---|---|
| 1 | SSL and forced HTTPS | Install the certificate in cPanel, set WordPress and Site URLs to `https://`, add the redirect in `.htaccess` (guide section 9.6) | No | [x] Public HTTPS works; ownership/cPanel certificate evidence not captured | 28/11/2026 | Public site check; attach certificate details if required |
| 2 | No default admin username | Verify the actual login name and remove any unused default account | Warns if `admin` exists | [ ] Pending verification | Not verified | Verify in Users; do not infer username from display name |
| 3 | Strong password and 2FA | Long unique password; enable two-factor in the security plugin | No | [ ] Pending verification | Not verified | Attach redacted 2FA evidence |
| 4 | Login attempt limit | 5 failures lock the visitor for 15 minutes | Yes (`security.php`; live plugin active) | [x] Code present; live behavior not separately exercised | 28/11/2026 | `apex-farm-manager/includes/security.php` |
| 5 | File editing disabled | Active plugin defines `DISALLOW_FILE_EDIT` | Yes (`security.php`; live plugin active) | [x] Yes by active plugin code | 28/11/2026 | `apex-farm-manager/includes/security.php` |
| 6 | File permissions | Folders 755, files 644, `wp-config.php` 600 or 640 | No | [ ] Pending verification | Not verified | Verify in hosting file manager |
| 7 | Updates applied | Wordfence reported Elementor 4.4.0 → 4.4.2 (Critical) and WP Statistics 14.16.20 → 14.17.0 (Medium) | No | [ ] Updates pending | 28/11/2026 | Back up first, then update and retest |
| 8 | Unused themes and plugins removed | Hello Dolly was present but inactive in the reviewed plugin inventory | No | [ ] Cleanup pending | 28/11/2026 | Remove unused components after a verified backup |
| 9 | Firewall and malware scan | Wordfence is active; WAF showed Learning Mode until Nov 30, 2026. A scan completed Nov 27 with two plugin-upgrade findings; a rerun on Nov 28 failed to start a scan stage | No | [ ] Pending | 28/11/2026 | Resolve outbound/self-connectivity issue, complete WAF setup after learning period, and retain full scan output |
| 10 | Automated backups | Schedule with a backup plugin or cPanel; store a copy away from the server | No | [ ] Pending verification | Not verified | Configure backup and attach evidence |
| 11 | Successful restore demonstrated | Restore to the staging site and confirm it works | No | [ ] Pending verification | Not verified | Perform restore test and attach evidence |
| 12 | Form protection | Nonce, spam trap, minimum time, rate limit, validation, sanitising, escaping | Yes | [x] Implemented in project source | 28/11/2026 | `apex-farm-manager/includes/public.php` |
| 13 | SQL injection protection | Prepared statements and `$wpdb` insert/update/delete APIs | Yes | [x] Implemented in project source | 28/11/2026 | `apex-farm-manager/includes/db.php` |
| 14 | Hidden usernames and versions | `?author=` redirect, REST users hidden, generator tag removed, XML-RPC off | Yes | [x] Implemented in project source | 28/11/2026 | `apex-farm-manager/includes/security.php` |
| 15 | Security headers | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` | Yes | [x] Verified on live HTTP response | 28/11/2026 | Inspect response headers |
| 16 | Secrets kept private | `wp-config.php` ignored; exports and compiled docs excluded from public history | Repository | [x] Yes | 28/11/2026 | `.gitignore` and public repository file list |

## Findings and fixes
| Date | Finding | Fix | Result |
|---|---|---|---|
| November 28, 2026 | Wordfence scan history showed Elementor 4.4.0 → 4.4.2 (Critical) and WP Statistics 14.16.20 → 14.17.0 (Medium); a scan rerun failed to start a stage. WAF was in Learning Mode through Nov 30. | Do not update live plugins before a backup. Resolve scan connectivity, complete WAF setup after its learning period, then update and retest. | Security evidence remains incomplete; no 100% compliance claim |

## Summary
Backup scheduling and a staging restore were not verified during this review. Do not report either as completed until dated backup and restore evidence is attached. Rotate any credentials that may have appeared in earlier public repository history.
