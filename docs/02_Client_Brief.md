# 2. Client Brief

## 1. Client
Apex Poultry and Livestock Farm, owned by Ssemaganda Charles. Established 2022. Location: Hima, Kasese District (Near Hima Cement), Uganda. Telephone 0753016676. Email ssemaganda256@gmail.com. The business has no certifications or verified testimonials to display.

## 2. Goals
1. Give the farm a trustworthy online presence.
2. Let customers learn about the farm and see its real facilities.
3. Let customers find products and services and ask about them.
4. Make it easy to phone or email the farm.
5. Let the owner or staff update content without technical help.

## 3. Audience
People and businesses in Uganda looking for poultry and livestock products or related farm services; many will use a phone on a mobile network.

## 4. Scope
**Included:** Home, About Us, Poultry, Livestock, Products, Services, Blog/News, Contact, Privacy Policy; product and service catalogue with categories and optional prices; enquiry form with an admin inbox; one 500+ word article; SEO setup; security hardening; training and handover.
**Excluded (unless agreed later):** online payments, delivery tracking, mobile app, paid advertising, product photography, logo redesign, content not supplied by the owner.

## 5. Functional requirements
| ID | Requirement |
|---|---|
| F1 | Visitors can browse pages on phone, tablet and desktop |
| F2 | Visitors can search and filter the product list by name and category |
| F3 | Visitors can send an enquiry about an item or in general |
| F4 | Each enquiry is saved in the database and emailed to the farm |
| F5 | Admin can add, edit, hide and delete items and categories (CRUD) |
| F6 | Admin can read enquiries, set their status and delete them |
| F7 | Admin can publish and edit blog posts and pages |
| F8 | Prices are optional per item; if empty the site shows "Contact us for the price" |

## 6. Non-functional requirements
Responsive; fast (optimised images, caching); HTTPS everywhere; readable contrast; basic accessibility (alt text, keyboard focus, skip link); manageable by non-technical staff; backed up regularly.

## 7. Technical requirements
WordPress with a lightweight parent theme, a child theme for branding, a custom plugin with MySQL tables created with `dbDelta` and prepared statements; PHP 7.4 or newer; cPanel hosting with MySQL; SSL certificate.

## 8. Business requirements
Content must be true and approved by the owner. No invented products, prices, awards or reviews. Payments (if added later) stay in test mode until the owner authorises live use.

## 9. Requirements meeting record
| Date | Place | Present | Main points agreed |
|---|---|---|---|
| October 20, 2026 | Apex Farm Office, Hima, Kasese | Ssemaganda Charles (Client), Tabisa Azidah (Developer) | Discussed farm product catalogue (Sasoo poultry across age stages, day-old chicks, broilers, layers, dairy cattle, heifers, calves, meat goats, chopped maize silage, and fresh farm milk supply), contact details, pricing structure, Google Maps location near Hima Cement, enquiry workflow, and staff handover training. |

## 10. Information gathered and approved by client
All necessary assets and pricing updates were supplied and confirmed by the client:
- Confirmed list of livestock, poultry breeds, and farm feeds with approved prices, including the updated **Sasoo poultry** and **Fresh Farm Milk Supply** schedule:
  - **Day-Old Sasoo Chicks:** UGX 3,200 per chick (day old)
  - **1-Month-Old Sasoo Chicks (Fully Vaccinated):** UGX 11,000 per bird
  - **Sasoo Growers (2 Months Old):** UGX 22,000 per bird
  - **Mature Sasoo (3 Months and Above):** UGX 35,000 – UGX 50,000 per bird (ranges by age and size)
  - **Fresh Farm Milk Supply Service:** UGX 1,000 – UGX 2,000 per litre
- High-resolution photographs and farm video taken on the farm covering poultry units, sheds, paddocks, feeding pens, and silage storage.
- Verified physical GPS location near Hima Cement along Kasese-Fort Portal Road.
- Verified contact channels (phone numbers: 0753016676 / 0760208945; email: `ssemaganda256@gmail.com`).
- Consent form is provided in Section 1. The signed original was not available for verification in this submission review; do not treat this template as proof of signed consent.

## 11. Platform justification
WordPress suits a small business whose staff are not developers: the dashboard handles pages, posts and media; a large community keeps it maintained; and the child theme plus custom plugin still show real PHP, MySQL, CSS and JavaScript work. A framework such as Laravel would give more control but would make routine edits harder for the owner.
