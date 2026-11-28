# 13. Evidence Portfolio

**Project:** Apex Poultry and Livestock Farm website
**Evidence capture date:** November 28, 2026 (East Africa Time, UTC+3)
**Public website:** https://apex.skurgetech.org/
**GitHub repository:** https://github.com/azidahtabisa-dotcom/apex-poultry-livestock-farm

## Evidence handling note

The attached screenshots are captures of the public website and publicly accessible reports. They have not been edited to change scores, settings, dates, or results. This portfolio records only checks that were actually performed. A screenshot of a public page does not prove a private hosting, client-signoff, backup, Search Console, or email test.

## Evidence captured

| Figure | Screenshot | What it demonstrates | Capture / result |
|---|---|---|---|
| 1 | `evidence/01-live-home.png` | Live farm website, branded homepage, contact details, public navigation and farm content | Captured Nov 28, 2026, approximately 08:37 EAT |
| 2 | `evidence/02-robots.txt.png` | Public robots policy and sitemap declarations | Captured Nov 28, 2026, approximately 08:37 EAT |
| 3 | `evidence/03-sitemap-index.png` | Public Yoast sitemap index links to post, page, category and author sitemaps | Captured Nov 28, 2026, approximately 08:37 EAT |
| 4 | `evidence/04-pagespeed-before-mobile.png` | PageSpeed mobile run before the indexing correction: Performance 78, Accessibility 90, Best Practices 100, SEO 66; LCP 5.2 s | Report captured Nov 28, 2026, 07:55 EAT |
| 5 | `evidence/05-pagespeed-after-mobile.png` | PageSpeed mobile run after indexing was allowed: Performance 74, Accessibility 90, Best Practices 100, SEO 92; LCP 7.2 s | Report captured Nov 28, 2026, 07:57 EAT |
| 6 | `evidence/06-github-repo.png` | Public source repository and visible commit count at capture | Captured Nov 28, 2026, approximately 08:37 EAT |
| 7 | `evidence/09-live-sasoo-full-catalogue.png` | Live Poultry page showing the Sasoo age-stage listings and published prices, plus separate broiler listings | Captured Nov 28, 2026, 15:42 EAT |
| 8 | `evidence/08-live-milk-service-price.png` | Live Services page showing fresh milk supply at UGX 1,000–2,000 per litre | Captured Nov 28, 2026, 15:41 EAT |

The PageSpeed runs occurred on either side of the indexing correction and are **not** a controlled before/after caching or image-optimisation experiment. Do not describe them as proof that caching improved speed. The later report still identifies high mobile LCP and optimisation opportunities.

## Additional live checks recorded

- The nine required public page URLs (Home, About, Poultry, Livestock, Products, Services, Blog/News, Contact, and Privacy Policy) returned HTTP 200 on Nov 28, 2026.
- The updated Poultry and Services pages were captured on Nov 28, 2026 after the wording correction. The poultry capture shows day-old Sasoo at UGX 3,200, fully vaccinated one-month Sasoo at UGX 11,000, two-month Sasoo at UGX 22,000, and mature Sasoo at UGX 35,000–50,000; the services capture shows fresh milk at UGX 1,000–2,000 per litre.
- The homepage now emits `index, follow`; before correction it emitted `noindex, nofollow`. WordPress Reading settings were corrected, saved, and rechecked.
- `robots.txt`, the sitemap index, and the page sitemap return HTTP 200. The public robots file references the sitemap index.
- The homepage returned these security headers: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Permissions-Policy: camera=(), microphone=(), geolocation=()`. An HSTS response header was not observed in the test; confirm HTTPS/HSTS policy with the hosting provider.
- GitHub PRs #1 through #5 were confirmed merged; the public `main` branch had 24 commits when last checked.
- On November 28, 2026, the public catalogue was rechecked and screenshots were captured for day-old Sasoo (UGX 3,200), fully vaccinated one-month Sasoo (UGX 11,000), two-month Sasoo (UGX 22,000), mature Sasoo (UGX 35,000–50,000), and fresh milk (UGX 1,000–2,000 per litre). The public poultry gallery and footer were checked after correcting their legacy “Croiler(s)” labels to “Sasoo” through the dashboard-installed Apex Sasoo Wording plugin.

The plugin source (`apex-sasoo-wording/apex-sasoo-wording.php`) and installable package (`apex-sasoo-wording/apex-sasoo-wording.zip`) are included in the project submission ZIP. The plugin performs narrow replacement of the three known public theme labels; it does not change catalogue records or prices.

## Evidence still required

These are deliberately left as pending because they require private account access, a real operational test, or client/lecturer action:

1. Domain purchase/DNS receipts, hosting and database control-panel screenshots, and a real webmail send/receive test.
2. A dated off-site backup schedule and backup file listing, followed by a successful restore to staging.
3. Google Search Console property verification and proof that the sitemap was submitted.
4. A controlled speed comparison after real image/cache optimisation; the current PageSpeed pair is not such a comparison.
5. A successful Wordfence scan. A scan on Nov 27 reported Elementor 4.4.0 needing 4.4.2 (Critical) and WP Statistics 14.16.20 needing 14.17.0 (Medium); a rerun on Nov 28 failed to start a scan stage. The firewall was in Learning Mode through Nov 30. Back up before plugin updates, resolve scan connectivity with the host, finish firewall setup after Learning Mode, and retain the actual results.
6. Tablet-browser evidence, and a real enquiry test showing the message in the administrator inbox and the farm email.
7. Genuine signed client consent, NDA, lecturer approval, meeting and training records. Insert scans of the originals only; do not generate or simulate signatures.
8. After marking, evidence that the temporary examiner account was removed.

## Submission privacy

The public GitHub repository and submission ZIP exclude raw database dumps, credentials, and unreviewed private records. If an examiner specifically requires a database export, create and review a separate anonymised copy first; keep the original private.
