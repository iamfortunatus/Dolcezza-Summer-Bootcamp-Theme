# Dolcezza Summer Bootcamp — WordPress Theme

**Version 3.0.0** · Developed by Fortunatus | UfirstDEV Technologies · [ufirstdev.com](https://ufirstdev.com)

A standalone classic WordPress theme for **Dolcezza Summer Bootcamp** — a
free, virtual five-week program for teens aged 13 to 18, with three tracks
(Web Development, Finance and Investing, Product Design (UI/UX)) running
every Saturday for five weeks. Includes a working registration form built
for a parent/guardian-consented minor audience, an in-built settings panel
for editing every piece of content/colors/images without code, and a
referral program with tracking.

---

## Changelog

### 3.0.0
- Full pivot from the adult **Dolcezza Africa Accelerator** (a paid,
  scholarship-based accelerator with an admission/payment workflow) to the
  free, teen-focused **Dolcezza Summer Bootcamp**.
- Home page redesigned end to end for a 13-18 audience and restructured
  around the new program: 3 tracks instead of 4, a "Quick Facts" tile grid
  replacing the old scholarship fee card, a "Program Goals" section
  replacing the scholarship ledger, a numbered step-by-step "How It Works"
  replacing the alternating timeline, and a Saturday-by-Saturday schedule
  strip. New split hero layout with a floating track-preview card.
- New brand palette built around deep indigo/violet, coral-orange, mint,
  sky blue, and berry pink (`--navy`/`--blue`/`--gold` settings repurposed
  accordingly), pill-shaped buttons, and a Poppins + Nunito type pairing.
- The application form is now a registration form matching the program's
  actual registration document: student information, parent/guardian
  information (required, since the audience is minors), track selection,
  access and availability, and consent and declaration — replacing the old
  scholarship/track/motivation/internship application flow.
- Database schema rebuilt around the new registration fields (student and
  guardian details, device/internet access, consent name/signature/date)
  in place of the old scholarship-application fields. Registration IDs now
  use the `DSB-YYYY-XXXX` format (was `DZA-YYYY-XXXXX`), assigned instantly
  on submission since there is no payment or admission gate.
- The admin "Applications" screen is now "Registrations": payment/admission
  filtering and summary cards (which depended on a Paystack-linked
  `wp_mat_payments` table) were removed entirely, since the program is
  free with no payment step; replaced with track-based counts and filters
  matching the new fields.
- Registration and admin notification emails rewritten for the new
  merge-tag set (student/guardian details, track, device, registration ID).
- Dashicons is now explicitly enqueued on the front end (`wp_enqueue_style( 'dashicons' )`)
  — previously it only auto-loaded for logged-in users with the admin
  toolbar showing, so icons could silently fail to render for ordinary
  visitors.

### 2.4.0
- Full rebrand from "MA Talent 5K Scholars" to **Dolcezza Africa Accelerator**.
- Landing page rebuilt around the Accelerator's actual offer: a single flat
  97% scholarship (₦10,500 to confirm a seat on a ₦350,000 course), four
  tracks instead of two, five named scholarships instead of seven, plus new
  "Who This Is For", "Programme Schedule", and "FAQ" sections.
- New brand palette (navy `#08143c`, blue `#07278c`, gold `#be8c47`).
- Scholar IDs now use the `DZA-YYYY-XXXX` format.
- The application form's CSRF protection was replaced with a real, unguessable
  per-session token (see **Security notes** below) — the previous placeholder
  token was not actually cryptographically safe despite earlier documentation
  claiming otherwise.
- Client IP logging now trusts `REMOTE_ADDR` first instead of spoofable
  `X-Forwarded-For`/`Client-IP` headers.

### 2.0.1
- Fixed a critical error that could occur after submitting the application
  form, caused by two issues: a function defined directly in the template
  file (which can fatal if the template is parsed more than once in a
  request), and the referral-tracking database column not being guaranteed
  to exist before the form handler tried to use it on sites that updated
  theme files without reactivating. The database upgrade now runs first on
  every page load, and the form submission is defensive even if a site's
  database hasn't caught up yet — applications will save successfully either
  way. Email sending is also now wrapped so a misconfigured mail/SMTP plugin
  can never block a successful submission.

### 2.0.0
- Application success confirmation is now a proper modal dialog (was a small
  inline banner) — clearer, unmissable confirmation after submitting.
- Applications screen: view full submission details for any application, and
  delete applications you no longer need.
- Logo is now uploadable and resizable from Theme Settings → Design & Images.
- Fixed a barely-visible decorative ring in the hero illustration.
- Theme Settings → Emails tab: fully editable applicant confirmation and
  admin notification email templates, each with its own on/off toggle.

### 1.0.0
- Initial release: landing page, application form, referral program, theme
  settings panel.

---

## What's included

- **Landing page** (`front-page.php`) — hero, impact stats, an "About" section
  with the scholarship fee breakdown, a "Who This Is For" section, four
  track cards (Frontend, Backend, UI/UX, Data Analytics), a scholarship
  ledger showcasing the five named scholarships, a six-step "how it works"
  timeline, a programme schedule section, an FAQ, and a closing CTA. Every
  piece of text and every image on this page is editable from
  **Appearance → Theme Settings**.
- **Application form page** (`page-apply.php`) — the full 7-section form:
  scholarship selection, personal information, location, background and
  eligibility, track preference, motivation and readiness, and consent and
  submission — plus an optional **Referral ID** field that only appears when
  the referral module is switched on.
- **Working form backend** (`inc/form-handler.php`) — validates every field,
  saves submissions to a dedicated database table, and emails the admin.
- **Theme Settings panel** (`inc/theme-settings.php`, under
  **Appearance → Theme Settings**) — edit all landing-page copy, the brand
  colors, and swap in your own images, no code required.
- **Referral program** (`inc/referral-module.php`, under **Referrals** in the
  admin sidebar) — create referral codes, set an amount owed per referral,
  track how many applications used each code, and turn the whole feature on
  or off with one checkbox.
- **Admin screen** (`inc/admin-applications.php`) — view all submitted
  applications in wp-admin under **Applications**, including which referral
  code (if any) was used, with CSV export.
- Fully responsive CSS (desktop / tablet / mobile) with no build step.

---

## Installation

1. Zip the `ma-talent-5k-scholars` folder (if it isn't already a `.zip`).
2. In wp-admin, go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload the zip and click **Activate**.
4. Activating the theme automatically creates two database tables:
   `wp_matalent_applications` (submissions) and `wp_matalent_referrals`
   (referral codes). Table/column names keep their original `matalent_`
   prefix internally — only user-facing branding changed.

### Updating an existing install
If you already have an earlier version of this theme active and are
updating the files (rather than installing fresh), you do **not** need to
deactivate and reactivate — the theme detects the new version automatically
on the next page load and runs any needed database updates before anything
else. If you replace the files via FTP/file manager, just visit any page on
the site once after uploading (logged in or not) to trigger that check.

---

## Required setup after activation

### 1. Create the Apply page
The form template needs an actual WordPress page to live on:

1. Go to **Pages → Add New**.
2. Title it "Apply" (or whatever you like).
3. In the **Page Attributes** panel (right sidebar), set **Template** to
   **Apply Page (Application Form)**.
4. Publish the page.

If you skip this step, every "Apply to the Accelerator" link on the site
points to `/apply/`, which 404s until a page exists there. Once you create
the page (with any slug), the theme automatically finds it and links to it
everywhere.

### 2. Create a Terms & Conditions page
The consent section links to `/terms-and-conditions/`. Create a page with
that slug and add your actual terms.

### 3. Review Theme Settings
Go to **Appearance → Theme Settings** and look over the tabs (**Content**,
**Tracks & Scholarships**, **Design & Images**). Everything is pre-filled
with sensible defaults matching the Accelerator brief — update anything that
needs to change for your real launch (cohort start date, exact scholarship
names, brand colors, your own photography).

### 4. Set up the navigation menu (optional)
The header/footer work out of the box with a sensible fallback menu. For
custom navigation, go to **Appearance → Menus**, create a menu, assign it to
the **Primary Menu** location, and it overrides the fallback.

### 5. Confirm your site can send email
Submissions are emailed to your WordPress **admin email**
(**Settings → General → Administration Email Address**). Many hosts block
PHP's default `mail()` function, which `wp_mail()` relies on by default. If
admin emails aren't arriving, install an SMTP plugin (e.g. WP Mail SMTP) and
connect it to a transactional email provider — this is a hosting-level
issue, not a theme issue.

---

## Theme Settings (Appearance → Theme Settings)

Everything on the landing page and application page is editable here,
organized into four tabs:

- **Content** — announcement bar, cohort date, hero section, impact stats,
  "who this is for" cards, the "how it works" timeline, programme schedule,
  FAQ, closing CTA, footer tagline, and the apply page's heading/subtext/
  success message.
- **Tracks & Scholarships** — all four track titles/descriptions/skills, and
  all five named scholarships.
- **Design & Images** — your logo (upload + width control), the brand colors
  (with a color picker), and image uploads (hero, track visuals). Leave an
  image field empty to keep using the bundled SVG illustration for that spot.
- **Emails** — see the dedicated section below.

The **cohort date** is a single field that automatically populates
everywhere it's referenced (announcement bar, hero, closing CTA, the
disabled cohort field on the application form, and every new submission
saved to the database) — change it once, it updates everywhere.

### Logo
Upload any image (PNG, JPG, or SVG) under **Design & Images → Logo**. Set
its display width in pixels — height scales automatically to keep it in
proportion, so you don't need to pre-resize the file yourself. Leave the
logo field empty to fall back to the built-in "Dolcezza Africa" text
wordmark, styled in the brand colors.

---

## Emails (Theme Settings → Emails tab)

Two emails are sent automatically every time someone submits the
application form — both fully editable, including being able to turn
either one off independently.

### Applicant confirmation email
Sent to the email address the applicant entered on the form.

- **Send this email** — toggle on/off.
- **From name / From email** — what the applicant sees as the sender.
  Leave From email blank to send from your site's admin email address.
- **Subject line** and **Email body** — full templates using merge tags
  (see below).

### Admin notification email
Sent to you (or whoever you choose) every time a new application comes in.

- **Send this email** — toggle on/off.
- **Send to** — leave blank to use your site's admin email, or enter one or
  more addresses (comma-separated) to notify a team instead of just one
  person.
- **Subject line** and **Email body** — full templates using merge tags.

### Merge tags
Both templates support the same set of tags — drop any of these into a
subject line or body and they're replaced with the real submitted values
when the email actually sends:

```
{first_name} {last_name} {email} {phone} {gender} {country} {state_city}
{scholarship} {track} {cohort_date} {current_status} {education_level}
{prior_experience} {internship_support} {motivation} {referral_code}
{application_id} {applications_url}
```

`{referral_code}` reads "None" if the applicant didn't enter one (or if the
referral module is off). `{applications_url}` links straight to the
Applications screen in wp-admin — handy in the admin notification email.

Both email bodies are sent as plain text, so they display reliably across
every email client without needing an HTML template to maintain.

---

### Turning it on or off
At the top of the Referrals screen is a single checkbox: **Enable the
referral program**. This is the master switch:

- **On** — a "Referral ID" field appears near the end of the application
  form (optional; applicants can leave it blank). If someone enters a code,
  it's checked against your active referral codes; an unrecognized or
  deactivated code shows a gentle inline error so they can fix it or clear
  the field.
- **Off** — the field disappears from the form entirely and no referral
  validation runs. Existing referral codes and their usage history are
  preserved — nothing is deleted by switching this off.

### Creating a referral code
Fill in the referrer's name, an optional email, how much they're owed per
referral and in what currency, and optionally a custom code (otherwise one
is generated automatically from their name, e.g. `JOHN-4F2A`).

### Tracking usage
The referral table shows, per code: total uses, total amount owed (uses ×
amount-per-referral), and an active/inactive status. Click **Edit** on any
row to change the payout amount, owner details, or deactivate a code without
deleting its history. **Delete** permanently removes a code (its usage stays
attached to past applications by code string, but the code can no longer be
used or edited).

### Where the data lives
- `wp_matalent_referrals` — one row per referral code.
- `wp_matalent_applications.referral_code` — which code (if any) each
  applicant used, visible as a column in **Applications** and in the CSV
  export.

---

## Where applications go

Every submission is:

1. **Saved to the database** — table `wp_matalent_applications`. View all
   submissions in wp-admin under **Applications**. Export everything to CSV
   from that screen.
2. **Emailed to both the applicant and the admin** — see the Emails section
   above for how to edit, or turn off, either notification.

### Viewing and deleting applications
From the **Applications** list, click **View** on any row to see every
field that application submitted, grouped the same way as the application
form itself (scholarship, personal info, location, eligibility, track,
motivation, consent, plus submission metadata like IP address and exact
timestamp). From either the list or the detail view, **Delete** permanently
removes that application — there's a confirmation prompt first, and the
action cannot be undone.

### Application confirmation
After submitting, applicants see a confirmation **modal** (not just inline
text) confirming their application was received, using the title/text set
in **Theme Settings → Content → Apply Page**. If the form has validation
errors instead, those show inline above the form, which stays filled in
with what they already entered so they don't have to start over.

---

## Customizing content without code

Nearly everything that used to require editing PHP files is now in
**Appearance → Theme Settings** — see that section above. The few things
still defined in code, because they affect form validation logic and not
just display text:

- The exact list of **dropdown options** for current status, education
  level, and prior experience — these live in `inc/form-handler.php` in
  `matalent_current_status_options()` and `matalent_education_level_options()`
  and `matalent_experience_options()`. Editing the *labels* here also updates
  what's stored in the database and emailed to you.
- The four **track keys** (`frontend_development` / `backend_development` /
  `ui_ux_design` / `data_analytics`) and the five **scholarship keys** — the
  display *names* are editable in Theme Settings, but the underlying keys
  are used internally for URL parameters (`?track=...`) and database values.

---

## Notes on the database tables

```sql
wp_matalent_applications (
  id, scholar_id, application_status, submitted_at, scholarship, first_name,
  last_name, email, phone, gender, country, state_city, current_status,
  education_level, track, cohort_start, motivation, prior_experience,
  internship_support, terms_accepted, referral_code, ip_address
)

wp_matalent_referrals (
  id, code, owner_name, owner_email, amount_per_referral, currency,
  is_active, created_at
)
```

Both tables are created on theme activation and are **not** removed if you
switch themes — your data is safe even if you deactivate the theme later.
To remove them, drop the tables manually via phpMyAdmin or a database
plugin.

---

## Security notes

- All form input is sanitized and validated server-side before it touches
  the database.
- The application form uses a real, per-session, unguessable token
  (`wp_hash()`-derived, not a plain nonce) to avoid the "session expired on
  cached pages" problem while still providing genuine CSRF protection — a
  fixed, publicly-computable timestamp token is no longer used. The settings
  save and every referral action (create/update/delete/toggle) are protected
  by standard WordPress nonces.
- A hidden honeypot field on the application form silently catches basic
  bots.
- All output is escaped (`esc_html`, `esc_attr`, `esc_url`) to prevent
  stored XSS from submitted data appearing in wp-admin.
- Every admin screen in this theme (Applications, Theme Settings,
  Referrals) requires the `manage_options` capability — administrators only.
- Client IP is read from `REMOTE_ADDR` first (not a spoofable
  `X-Forwarded-For`/`Client-IP` header), so logged IPs are trustworthy for
  basic auditing.

---

## Browser support

Built with modern CSS (Grid, Flexbox, `:has()` for a small visual
enhancement on form fields). Fully supported in all current versions of
Chrome, Firefox, Safari, and Edge. The `:has()` selector enhancement
degrades gracefully — older browsers simply won't highlight the selected
radio/checkbox option with a gold border, but the form remains fully
functional.
