# Homepage by Shivam (Figma V1)

Isolated WordPress page template for staging preview. Does not replace `page-templates/home.php`.

## Preview on staging

1. Deploy the `staging` branch (GitLab CI).
2. In WP Admin, create a page (e.g. **Home Figma V1**).
3. Assign template **Home — Figma V1 (Shivam)**.
4. Open the page URL on staging.

## Editing content (ACF)

On pages using this template, use the **Homepage Figma V1 (Shivam)** field group:

- **Banner** — heading, subtext, CTA, hero image
- **About** — copy, CTA, dashboard and overlay images
- **Partners** — copy, CTA, logo repeater
- **Testimonials** — heading, repeater (quote, name, role, optional avatar)
- **Contact** — left column text; **RSVP Form ID (fallback)** when the page body has no form
- **Footer** — copyright line (link columns still default from JSON until extended in ACF)

Empty ACF fields fall back to [`app/data/homepage-by-shivam.json`](../../app/data/homepage-by-shivam.json).

After changing fields in WP Admin, sync ACF JSON if your workflow exports to `app/acf-json/group_homepage_figma_v1.json`.

## Contact form (RSVP plugin)

**Preferred:** Add the RSVP form in the **page editor** (same as the legacy homepage), e.g. shortcode:

`[signupform id="1"]`

The contact section renders page content first. If the body is empty, the theme builds a fallback RSVP form (Figma field layout) using **RSVP Form ID (fallback)** from ACF or JSON.

reCAPTCHA and validation use the existing RSVP scripts plus theme `form.js` on this template only.

## Build CSS

From the theme directory: `npm run build` (updates `assets/dist/css/homepage-by-shivam/*`).
