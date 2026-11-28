# 8. Evidence Checklist

Take full-screen screenshots that show the date and your own account name or address bar. Do not crop out the URL. Hide passwords. Number the figures in the order of this list.

| # | Evidence | Real thing needed first | Date taken | Done |
|---|---|---|---|---|
| 1 | Domain registration page and receipt | Original registrar receipt not available in this review | Not verified | [ ] Attach original receipt |
| 2 | DNS or nameserver settings | Live site resolves, but registrar/DNS account evidence was not available | Not verified | [ ] Attach real DNS screenshot |
| 3 | `nslookup` or DNS checker result for the domain | Live web requests succeeded; a dated DNS lookup screenshot was not captured | Not verified | [ ] Capture result |
| 4 | cPanel home page | Hosting account access/evidence not available | Not verified | [ ] Attach screenshot |
| 5 | cPanel MySQL database and user | Hosting database panel was not inspected | Not verified | [ ] Attach redacted screenshot |
| 6 | File Manager showing the WordPress files | Hosting file manager was not inspected | Not verified | [ ] Attach screenshot |
| 7 | Staging subdomain created and opening | No staging URL/restore evidence verified | Not verified | [ ] Create or verify staging |
| 8 | Two professional email accounts in cPanel | Account setup not verified | Not verified | [ ] Attach approved account list |
| 9 | Webmail: one sent and one received message | No real message send/receive test performed in this review | Not verified | [ ] Perform and capture test |
| 10 | SSL certificate details in the browser (padlock) | Public site responds over HTTPS; certificate details screenshot was not captured | 28/11/2026 | [ ] Attach certificate details |
| 11 | Site opening on HTTPS with no mixed-content warning | HTTPS request succeeded; browser console/mixed-content check not completed | 28/11/2026 | [ ] Test and capture console |
| 12 | Security plugin settings and scan result | Wordfence is active; its firewall was still in Learning Mode until 30/11/2026 when checked | 28/11/2026 | [ ] Run scan and attach dated results |
| 13 | Backup file list and scheduled backups | No verified backup plugin and schedule was found in the live plugin inventory | Not verified | [ ] Configure and attach evidence |
| 14 | Restore test result | Restore done | Not verified | [ ] Perform and document |
| 15 | Google Search Console: ownership verified | Account access not available in this review | Not verified | [ ] Attach verification |
| 16 | Search Console: sitemap submitted | Live sitemap index and robots.txt are accessible; Search Console submission is not verified | 28/11/2026 | [ ] Confirm in Search Console |
| 17 | Speed test before indexing fix | PageSpeed report captured before the live noindex setting was corrected | 28/11/2026 | [x] PSI report linked below |
| 18 | Speed test after indexing fix | PageSpeed report captured after allowing indexing; this is not a cache-optimisation comparison | 28/11/2026 | [x] PSI report linked below |
| 19 | GitHub repository, 8 or more commits, merged pull request | Public repository with the required commit history and merged PR evidence | 28/11/2026 | [x] Yes |
| 20 | Working site on phone, tablet and desktop | PageSpeed emulated mobile/desktop reports exist; direct device/tablet usability evidence was not captured | 28/11/2026 | [ ] Capture real device screenshots |
| 21 | Enquiry form test: message in admin inbox and in the email | Production submission/inbox/email evidence not verified during this review | Not verified | [ ] Attach a real test record |
| 22 | Signed consent letter, NDA, and training record | Signed originals and training attendance were not verified in this review | Not verified | [ ] Attach genuine signed records |
| 23 | Updated Sasoo wording and live catalogue prices | WordPress catalogue and public Poultry, Services, and Products pages verified; footer/gallery wording corrected through the Apex Sasoo Wording plugin | 28/11/2026 | [x] Public text checked; retain live-page capture if required |

Record speed results honestly, whatever they are.

| Test | Page | Date | Mobile score | Desktop score | Load time | Notes |
|---|---|---|---|---|---|---|
| Before indexing fix | Home | 28/11/2026 07:55 | 78 | 96 | Mobile LCP 5.2 s; desktop LCP 1.3 s | PageSpeed report: https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/yx9p4t8msq3q73lt2lj1gn |
| After indexing fix | Home | 28/11/2026 07:57 | 74 | 91 | Mobile LCP 7.2 s; desktop LCP 1.7 s | PageSpeed report: https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/qn8yvxoiyeamx3cbr1pv75; results are not a controlled cache comparison |
