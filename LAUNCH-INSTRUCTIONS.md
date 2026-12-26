# Launching andyaltahawi.com on SiteGround — Step-by-Step

This package contains everything needed to launch the new site:

| File | What it is |
|---|---|
| `altahawi-international.zip` | The custom WordPress theme (design, SEO metadata, contact form, WhatsApp) |
| `altahawi-content-import.xml` | All 9 pages of content (WordPress import file) |
| `altahawi-international/` | The unzipped theme, if you ever want to edit files directly |

Time required: about 30–40 minutes. DNS is already done (GoDaddy points to SiteGround).

---

## Step 1 — Install WordPress on SiteGround

1. Log in at **https://my.siteground.com**.
2. Go to **Websites** → find `andyaltahawi.com` → click **Site Tools**.
   - If the site isn't created yet: **Websites → New Website → Existing Domain →** enter `andyaltahawi.com` → choose **Start New Website → WordPress** → set your admin email + a strong admin password → **Finish**.
3. If the site exists but WordPress isn't installed: in Site Tools go to **WordPress → Install & Manage → Install WordPress** (not WooCommerce). Choose an admin username (avoid "admin"), a strong password, and your email.
4. Note the WordPress admin URL: `https://andyaltahawi.com/wp-admin`.

## Step 2 — Enable SSL (HTTPS)

1. In Site Tools: **Security → SSL Manager** → select the domain → **Let's Encrypt** → **Get**.
2. After it's issued: **Security → HTTPS Enforce** → toggle **ON**.

## Step 3 — Upload and activate the theme

1. Log in to `https://andyaltahawi.com/wp-admin`.
2. Go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose `altahawi-international.zip` → **Install Now** → **Activate**.
4. On activation the theme automatically sets pretty permalinks and (once content is imported) the front page. No configuration screens needed.

## Step 4 — Import the page content

1. In wp-admin: **Tools → Import → WordPress → Install Now**, then **Run Importer**.
2. Choose `altahawi-content-import.xml` → **Upload file and import**.
3. Assign the imported author to your admin user. (No need to check "Download and import file attachments" — images ship inside the theme.)
4. After import, go to **Appearance → Themes**, click into any other theme and back, OR simply visit **Settings → Reading** and confirm **Your homepage displays: A static page → Homepage: "Home"**. If it isn't set, set it manually (the theme also sets it automatically on the next theme activation).
5. Visit **Settings → Permalinks** and click **Save Changes** once (flushes rewrite rules so `/record/longfin-statement/` resolves).

## Step 5 — Route contact email to info@directlylisted.com

The theme's contact form already sends to **info@directlylisted.com**. To make delivery reliable (not land in spam), send through authenticated SMTP:

1. In wp-admin, install the plugin **WP Mail SMTP** (Plugins → Add New).
2. Recommended setup with SiteGround: in Site Tools → **Email → Accounts**, create a mailbox such as `noreply@andyaltahawi.com`.
3. In WP Mail SMTP choose **Other SMTP** and enter:
   - SMTP host: `mail.andyaltahawi.com` (shown in Site Tools → Email → Accounts → Mail Configuration)
   - Encryption: SSL, Port: 465
   - Username: `noreply@andyaltahawi.com` + its password
   - From email: `noreply@andyaltahawi.com`, From name: `Andy Altahawi Website`
4. Use the plugin's **Email Test** tab and send a test to `info@directlylisted.com`. Confirm it arrives.
5. Also submit the site's own contact form once from the live Contact page and confirm it arrives at info@directlylisted.com with Reply-To set to the visitor's address.

> Note: because the form sends **to** `info@directlylisted.com` (a different domain), SPF/DKIM for andyaltahawi.com only needs to cover the **From** address, which the SMTP setup above handles.

## Step 6 — Verify the WhatsApp connect

The floating green button (every page, bottom-right) and the Contact page link both open:
`https://wa.me/19495292500` → chats with **+1 949-529-2500** with a pre-filled greeting.

- Make sure that number is registered on WhatsApp (ideally **WhatsApp Business**, so you can add a business profile, greeting message, and away autoresponder).
- Test from a phone: tap the button on the live site → confirm the chat opens to the right account.

## Step 7 — Caching & performance (SiteGround)

1. Site Tools → **Speed → Caching** → enable **NGINX Direct Delivery** and **Dynamic Cache**.
2. In wp-admin, install **Speed Optimizer** (SiteGround's own plugin) and accept the recommended defaults.
3. After any theme edit, purge the cache (Speed Optimizer → Purge SG Cache).

## Step 8 — SEO plumbing

The theme already outputs, on every page, with no plugin required:
- Unique `<title>` and meta description per page
- The full 400+ term keyword taxonomy as `<meta name="keywords">` and JSON-LD `keywords`
- Schema.org **Person**, **LegalService**, and **WebSite** structured data (plus **WebPage** markup on the Record/Longfin pages)
- Open Graph / Twitter cards

Remaining one-time steps:
1. **Settings → Reading**: confirm "Discourage search engines" is **UNCHECKED**.
2. Create a free [Google Search Console](https://search.google.com/search-console) property for `andyaltahawi.com`, verify via DNS (GoDaddy TXT record) and submit the sitemap: `https://andyaltahawi.com/wp-sitemap.xml` (WordPress generates this automatically).
3. Optional: repeat with [Bing Webmaster Tools](https://www.bing.com/webmasters) (imports from Search Console in one click).

## Step 9 — Final pre-launch checklist

- [ ] Home, About, International Advisory, both listing pages, ELOC, Record, Longfin Statement, Contact all load with the design (dark navy header, gold accents)
- [ ] `https://andyaltahawi.com/record/longfin-statement/` resolves (if 404: Settings → Permalinks → Save)
- [ ] Contact form test message received at info@directlylisted.com
- [ ] WhatsApp button opens chat with +1 949-529-2500
- [ ] HTTPS enforced (http:// redirects to https://)
- [ ] Mobile: menu toggle works, pages readable (test on a phone)
- [ ] View page source on the homepage: confirm `<meta name="keywords"` and the `application/ld+json` block are present

## Ongoing

- Content edits: every page except Home is editable under **Pages** in wp-admin. The homepage layout lives in the theme (`front-page.php`) for design integrity — edit it under Appearance → Theme File Editor or ask for a revision.
- Keep WordPress core + plugins auto-updated (SiteGround does this by default).
- Backups: Site Tools → **Security → Backups** — SiteGround keeps 30 daily backups automatically on GrowBig/GoGeek plans.

---

## Appendix — updating the keyword list later

Edit `altahawi-international/inc/seo-keywords.php` (one keyword per array entry). It feeds both the meta keywords tag and the JSON-LD automatically. Re-upload via Appearance → Theme File Editor or SFTP.
