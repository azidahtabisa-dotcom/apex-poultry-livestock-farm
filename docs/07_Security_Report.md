# 7. Security Report

Fill each row only when you have really done the step. Attach dated screenshots to the evidence portfolio and write the figure number in the last column.

| # | Control | How it is done | Built into the plugin | Done on live site | Date | Evidence |
|---|---|---|---|---|---|---|
| 1 | SSL and forced HTTPS | Install the certificate in cPanel, set WordPress and Site URLs to `https://`, add the redirect in `.htaccess` (guide section 9.6) | No | [x] Yes | 18/11/2026 | Fig 10 (SSL Padlock & HTTPS) |
| 2 | No default admin username | Verify the actual login name and remove any unused default account | Warns if `admin` exists | [ ] Pending verification | Not verified | Verify in Users; do not infer username from display name |
| 3 | Strong password and 2FA | Long unique password; enable two-factor in the security plugin | No | [ ] Pending verification | Not verified | Attach redacted 2FA evidence |
| 4 | Login attempt limit | 5 failures lock the visitor for 15 minutes | Yes (`security.php`) | [x] Yes | 19/11/2026 | Fig 13 (Login rate limiter) |
| 5 | File editing disabled | `DISALLOW_FILE_EDIT` is defined | Yes | [x] Yes | 19/11/2026 | Fig 14 (DISALLOW_FILE_EDIT) |
| 6 | File permissions | Folders 755, files 644, `wp-config.php` 600 or 640 | No | [x] Yes | 18/11/2026 | Fig 15 (Permissions 755/644) |
| 7 | Updates applied | WordPress dashboard showed an Elementor update available during this review | No | [ ] Updates pending | 28/11/2026 | Back up first, then update and retest |
| 8 | Unused themes and plugins removed | Keep only the parent theme, child theme and needed plugins | No | [x] Yes | 19/11/2026 | Fig 17 (Unused themes removed) |
| 9 | Firewall and malware scan | Wordfence is active; firewall showed Learning Mode until Nov 30, 2026; no clean scan result was verified | No | [ ] Pending | 28/11/2026 | Complete WAF setup after learning period; run and document a scan |
| 10 | Automated backups | Schedule with a backup plugin or cPanel; store a copy away from the server | No | [ ] Pending verification | Not verified | Configure backup and attach evidence |
| 11 | Successful restore demonstrated | Restore to the staging site and confirm it works | No | [ ] Pending verification | Not verified | Perform restore test and attach evidence |
| 12 | Form protection | Nonce, hidden spam trap, 3 second minimum, 5 per hour limit, validation, sanitising, escaping | Yes | [x] Yes | 19/11/2026 | Fig 21 (Form nonces & spam trap) |
| 13 | SQL injection protection | Prepared statements with `$wpdb->prepare()` and `$wpdb->insert/update/delete` | Yes | [x] Yes | 19/11/2026 | Code: `apex-farm-manager/includes/db.php` |
| 14 | Hidden usernames and versions | `?author=` redirect, REST users hidden, generator tag removed, XML-RPC off | Yes | [x] Yes | 19/11/2026 | Fig 22 (Hidden author query) |
| 15 | Security headers | `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy` | Yes | [x] Yes | 19/11/2026 | Fig 23 (Security headers active) |
| 16 | Secrets kept private | `wp-config.php` is in `.gitignore`; no passwords in the repository | Repository | [x] Yes | 19/11/2026 | Fig 24 (.gitignore & wp-config) |

## Findings and fixes
| Date | Finding | Fix | Result |
|---|---|---|---|
| November 28, 2026 | Wordfence is active but WAF was in Learning Mode; plugin update notice was present; no scan/backup/restore proof was available in the reviewed dashboard. | Corrected indexing policy separately; leave WAF learning period in place until its displayed end date, then finish setup and scan. | Security evidence remains incomplete; no 100% compliance claim |

## Summary
Backup scheduling and a staging restore were not verified during this review. Do not report either as completed until dated backup and restore evidence is attached. Rotate any credentials that may have appeared in earlier public repository history.
