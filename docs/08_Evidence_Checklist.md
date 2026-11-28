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
| 12 | Security plugin settings and scan result | Wordfence is active; its firewall was still in Learning Mode until 30/11/2026 when checked | 28/11/2026 | [ ] Run scan and attach dated results |
| 13 | Backup file list and scheduled backups | No verified backup plugin and schedule was found in the live plugin inventory | Not verified | [ ] Configure and attach evidence |
| 14 | Restore test result | Restore done | Not verified | [ ] Perform and document |
| 15 | Google Search Console: ownership verified | Account access not available in this review | Not verified | [ ] Attach verification |
| 16 | Search Console: sitemap submitted | Live sitemap index and robots.txt are accessible; Search Console submission is not verified | 28/11/2026 | [ ] Confirm in Search Console |
| 17 | Speed test before indexing fix | PageSpeed report captured before the live noindex setting was corrected | 28/11/2026 | [x] PSI report linked below |
| 18 | Speed test after indexing fix | PageSpeed report captured after allowing indexing; this is not a cache-optimisation comparison | 28/11/2026 | [x] PSI report linked below |
| 19 | GitHub repository, 8 or more commits, merged pull request | Public repository with the required commit history and merged PR evidence | 28/11/2026 | [x] Yes |
| 20 | Working site on phone, tablet and desktop | Live pages and Lighthouse desktop/mobile checked; tablet device check still needs evidence | 28/11/2026 | [ ] Add tablet screenshot |
| 21 | Enquiry form test: message in admin inbox and in the email | Production submission/inbox/email evidence not verified during this review | Not verified | [ ] Attach a real test record |
| 22 | Signed consent letter, NDA, and training record | Documents are present; signatures and training evidence must be verified from originals | Not verified | [ ] Attach signed records |

Record speed results honestly, whatever they are.

| Test | Page | Date | Mobile score | Desktop score | Load time | Notes |
|---|---|---|---|---|---|---|
| Before indexing fix | Home | 28/11/2026 07:55 | 78 | 96 | Mobile LCP 5.2 s; desktop LCP 1.3 s | PageSpeed report: https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/yx9p4t8msq3q73lt2lj1gn |
| After indexing fix | Home | 28/11/2026 07:57 | 74 | 91 | Mobile LCP 7.2 s; desktop LCP 1.7 s | PageSpeed report: https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/qn8yvxoiyeamx3cbr1pv75; results are not a controlled cache comparison |
