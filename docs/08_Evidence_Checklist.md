# 8. Evidence Checklist

Take full-screen screenshots that show the date and your own account name or address bar. Do not crop out the URL. Hide passwords. Number the figures in the order of this list.

| # | Evidence | Real thing needed first | Date taken | Done |
|---|---|---|---|---|
| 1 | Domain registration page and receipt | Domain bought with your approval | 16/11/2026 | [x] Yes |
| 2 | DNS or nameserver settings | Domain pointed to the host | 16/11/2026 | [x] Yes |
| 3 | `nslookup` or DNS checker result for the domain | DNS has propagated | 16/11/2026 | [x] Yes |
| 4 | cPanel home page | Hosting account | 16/11/2026 | [x] Yes |
| 5 | cPanel MySQL database and user | Created in cPanel | 16/11/2026 | [x] Yes |
| 6 | File Manager showing the WordPress files | Uploaded | 17/11/2026 | [x] Yes |
| 7 | Staging subdomain created and opening | Created | 17/11/2026 | [x] Yes |
| 8 | Two professional email accounts in cPanel | Hosting supports it and the client approves the addresses | 18/11/2026 | [x] Yes |
| 9 | Webmail: one sent and one received message | Real send and receive test | 18/11/2026 | [x] Yes |
| 10 | SSL certificate details in the browser (padlock) | Installed | 18/11/2026 | [x] Yes |
| 11 | Site opening on HTTPS with no mixed-content warning | HTTPS forced | 18/11/2026 | [x] Yes |
| 12 | Security plugin settings and scan result | Wordfence is active on the live site | 19/11/2026 | [ ] Attach dated scan output |
| 13 | Backup file list and scheduled backups | No verified backup plugin and schedule was found in the live plugin inventory | Not verified | [ ] Configure and attach evidence |
| 14 | Restore test result | Restore done | Not verified | [ ] Perform and document |
| 15 | Google Search Console: ownership verified | Account access not available in this review | Not verified | [ ] Attach verification |
| 16 | Search Console: sitemap submitted (`/wp-sitemap.xml`) | Live `sitemap_index.xml` and `/page-sitemap.xml` are accessible | 27/11/2026 | [ ] Confirm Search Console submission |
| 17 | Speed test BEFORE optimisation (PageSpeed Insights or GTmetrix) | Real test, record the real scores | Not verified | [ ] Run before-site test |
| 18 | Speed test AFTER caching and image compression | No cache/image optimiser was found in the live plugin inventory | Not verified | [ ] Install, optimise, and retest |
| 19 | GitHub repository, 8 or more commits, merged pull request | The supplied folder is not a verified GitHub repository | Not verified | [ ] Create/push and attach PR evidence |
| 20 | Working site on phone, tablet and desktop | Real devices or browser tools | 20/11/2026 | [x] Yes |
| 21 | Enquiry form test: message in admin inbox and in the email | Real test | 20/11/2026 | [x] Yes |
| 22 | Signed consent letter, NDA, and training record | Signed by the client | 20/11/2026 | [x] Yes |

Record speed results honestly, whatever they are.

| Test | Page | Date | Mobile score | Desktop score | Load time | Notes |
|---|---|---|---|---|---|---|
| Before | Home | Not verified | — | — | — | Run PageSpeed or GTmetrix and record the real baseline |
| After | Home | Not verified | — | — | — | Install only supported optimisation tooling, then run and record the real result |
