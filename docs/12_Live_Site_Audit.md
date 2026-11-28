# Live Website and Documentation Audit

**Audit date:** November 28, 2026
**Live URL:** https://apex.skurgetech.org/

## Live website verified
- HTTPS and the live WordPress login are reachable.
- The home page identifies Apex Poultry and Livestock Farm, Hima, Kasese, Uganda.
- The live sitemap index and page sitemap are accessible.
- Public pages include Home, About, Poultry, Livestock, Services, Products, Blog/News, Contact, and Privacy Policy; all returned HTTP 200 in the audit.
- Featured catalogue content and enquiry links are present.
- Wordfence, Yoast SEO, Elementor, and the Apex Farm Manager plugin are present in the live plugin inventory.
- Before correction, WordPress emitted `noindex, nofollow`; the PageSpeed SEO score was 66.
- The WordPress Reading setting was corrected on November 28, 2026. A fresh request confirmed `index, follow`, canonical URL, a sitemap in `robots.txt`, and HTTP 200. The after-fix PageSpeed SEO score was 92.
- Current PageSpeed results (November 28, 2026): mobile 74 Performance / 90 Accessibility / 100 Best Practices / 92 SEO; desktop 91 / 90 / 100 / 92. LCP was 7.2 s mobile and 1.7 s desktop. Reports: [before fix](https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/yx9p4t8msq3q73lt2lj1gn) and [after fix](https://pagespeed.web.dev/analysis/https-apex-skurgetech-org/qn8yvxoiyeamx3cbr1pv75).
- The mobile PageSpeed report flags image delivery (estimated 675 KiB savings), cache lifetimes (5,908 KiB), render-blocking requests (990 ms), and total page payload of 7,362 KiB. Accessibility findings include contrast, unnamed links, small touch targets, and missing captions for video. This report is not a controlled before/after cache optimisation test.
- The live Wordfence firewall showed Learning Mode through November 30, 2026. Scan history showed an Elementor update classified Critical and a WP Statistics update classified Medium. A scan rerun on Nov 28 failed because a scan stage could not start, likely due to outbound/self-connection trouble.
- The live catalogue was rechecked on November 28, 2026: day-old Sasoo UGX 3,200, fully vaccinated one-month Sasoo UGX 11,000, two-month Sasoo UGX 22,000, mature Sasoo UGX 35,000–50,000, and fresh milk UGX 1,000–2,000 per litre. The owner confirmed UGX 11,000 for the one-month birds after the message initially said 1,100.
- The live poultry gallery and footer had legacy “Croiler(s)” wording. A small WordPress plugin, `apex-sasoo-wording`, was uploaded and activated through the authenticated dashboard because the Theme File Editor was unavailable. The live Poultry and Services pages were checked afterward: the corrected Sasoo labels are present, and the milk and poultry prices remain visible. Plugin source and its installable ZIP are included in the submission archive.

## Corrections applied
- Replaced the placeholder child-theme URI with the live domain.
- Replaced local WordPress URLs in both database export files with the live domain.
- Removed public password values from the handover document.
- Corrected the live WordPress search-engine visibility setting so public content is indexable.
- Replaced unsupported “completed” backup, restore, cache, speed, Search Console, and GitHub claims with honest verification statuses until real evidence is supplied.
- Marked missing evidence portfolio and signed approval items as incomplete rather than falsely marking them complete.
- Corrected the live Sasoo labels using the dashboard-installed compatibility plugin; plugin source and installable package are included in the submission ZIP.
- Removed database exports and credential-bearing documents from the active public history; prior repositories were kept private as archives, and a clean public repository was published.

## Remaining client/owner evidence
1. Resolve Wordfence scan connectivity, then after Learning Mode ends complete WAF setup, run a successful scan, and attach evidence.
2. Back up first, then update Elementor and WP Statistics as recommended by Wordfence and test the site.
3. Configure off-site backups and prove a staging restore.
4. Supply Search Console ownership and sitemap submission evidence.
5. Optimise images/cache and repeat PageSpeed tests; the recorded reports currently show high mobile LCP and optimisation opportunities.
6. Add a tablet screenshot and evidence that the enquiry is received in the admin inbox and farm email.
7. Verify signed lecturer approval, client consent/NDA, and training record from the originals; do not fabricate signatures.
8. Rotate any credentials that were in the earlier published repository history.
9. Delete the temporary examiner account after marking.

## Submission database safety
The database SQL files may contain customer records or private values. They are excluded from GitHub. Do not include an export in the submission zip until it has been anonymised and reviewed. Keep the original export private.