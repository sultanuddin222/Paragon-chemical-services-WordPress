# Paragon Chemical Services WordPress theme

Custom WordPress theme for paragonchemicalservices.pk, built from the approved "website redesign" canvas.

- `paragon/` is the theme folder (it goes to `wp-content/themes/paragon/`).
- `.github/workflows/deploy-dev.yml` uploads it to the **/dev** site over FTPS. It never touches the live site.

## What is in the theme

- Homepage with hero slider, services carousel, before/after slider, projects, clients, reviews, products, guide tabs and FAQs.
- Page templates: About, Services hub, Service (used by all 70 service pages: 14 services and 56 specialist variations under `/services/<service>/<variation>/`), Projects (filterable gallery with lightbox), Contact (no form), FAQs (search and filter), Products, Product (Durovex and Flexora).
- Blog index, single post (reading progress and table of contents), archive, 404.
- Services mega menu on desktop and an accordion menu on mobile.
- WhatsApp is the main call to action everywhere. There are no forms. Email appears only near the bottom.
- Poppins headings, Inter body text, brand navy `#021149` and blue `#0071BC`.
- JSON-LD schema: business, Service, FAQPage and Product.
- All content lives in `paragon/data/*.json`, so wording can be changed in one place.

## SEO and Yoast

- The theme asks for **Yoast SEO**. Until it is active, a notice in the dashboard links to install or activate it, and the importer stays locked.
- `paragon/data/seo.json` holds the SEO title, meta description and focus keyword for all 80 pages (one primary keyword per page, no duplicates). The importer writes them into Yoast.
- New pages and posts: empty Yoast title, description and focus keyword are filled automatically on save.
- Images: the importer adds every theme photo to the Media Library with alt text and a title. Any new upload gets alt text and a title from its file name.

## Set up the /dev site

1. **Add the repository secrets** (GitHub: Settings > Secrets and variables > Actions > New repository secret):
   `FTP_SERVER`, `FTP_PORT` (21), `FTP_USERNAME`, `FTP_PASSWORD`. Never put these in a file.
2. **Deploy**: merge to `main`, or run "Deploy theme to /dev" from the Actions tab. It checks PHP syntax, then uploads `paragon/` to `wp-content/themes/paragon/` relative to the FTP account, which must be rooted at public_html/dev.
3. In the /dev WordPress admin: install and activate **Yoast SEO**, then activate the **Paragon** theme (Appearance > Themes).
4. Go to **Appearance > Paragon setup** and click **Run the import**. It runs in small batches and is safe to run again: it creates or updates the 80 pages, imports the photos, fills Yoast fields, sets Home as the front page and Blog as the posts page, and sets pretty permalinks if none are set.
5. Check contact details under **Appearance > Customize > Paragon contact details** (WhatsApp number, phones, email, address, Facebook, map).

## Old URLs and the live cutover

- `paragon/data/redirects.json` lists 301 redirects from old live URLs to their new pages (paths relative to the site root, so they also work on /dev). The query string is kept, so `gclid` and `utm_` tags from ads survive. Redirected old pages are left out of the Yoast sitemap.
- The ad landing pages (`/roof-waterproofing-landing-page/` and `/roof-waterproofing-landing-page-2/`) are never redirected and never touched by the importer. Give them Elementor's **Elementor Canvas** template, or the theme's **Full width (page builder)** template to keep the site header and footer.
- The blog lives in its own WordPress install at `/blogs/`. Switching this theme on the main site does not change it. The menu's Blog link goes to the URL under Appearance > Customize > Paragon contact details (default `https://paragonchemicalservices.pk/blogs/`).
- On the live site, run the importer with the "replace the body text" box ticked, so old Elementor layouts stop showing on the imported pages.

## Things to confirm before going live

These are estimates used so the design has no placeholders. Please confirm or correct them:

- "10+ years" and "since 2016"
- "1,000+ roofs treated"
- "3-year written warranty"
- WhatsApp number 0313-2012042
- The client logos (they match another company's list, so please confirm they are real Paragon clients)
- Whether the "Discovery Chemicals" brand should be mentioned with Durovex and Flexora

## Stock photos

Images named `stock-*.webp` are stock photos used only as illustrations where no job photo exists (for example bathrooms and basements). Their alt text says "illustrative stock photo". They are never used in the project gallery or before/after slider. Replace them with real job photos when available.
