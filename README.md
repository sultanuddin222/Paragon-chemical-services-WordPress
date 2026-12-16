# Paragon Chemical Services WordPress theme

Custom WordPress theme for paragonchemicalservices.pk, built from the approved "website redesign" canvas.

- `paragon/` is the theme folder (it goes to `wp-content/themes/paragon/`).
- `.github/workflows/deploy-dev.yml` uploads it to the **/dev** site over FTPS on every merge to `main`. It never touches the live site.
- `.github/workflows/deploy-live.yml` uploads it to the **live** site, only when started by hand and approved (see "Deploy to the live site").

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
- Ad landing pages: `/roof-waterproofing-landing-page/` and `/roof-waterproofing-landing-page-2/` use the "Ad landing page" template (no site menu, call and WhatsApp buttons). Their text is in `paragon/data/landing.json`. The importer copies their photos from the old site into the Media Library and creates the two pages where missing; an existing Elementor page with the same slug is never touched. Ad tracking code goes in Appearance > Customize > Paragon ad landing pages.

## Set up the /dev site

1. **Add the repository secrets** (GitHub: Settings > Secrets and variables > Actions > New repository secret):
   `FTP_SERVER`, `FTP_PORT` (21), `FTP_USERNAME`, `FTP_PASSWORD`. Never put these in a file.
2. **Deploy**: merge to `main`, or run "Deploy theme to /dev" from the Actions tab. It checks PHP syntax, then uploads `paragon/` to `wp-content/themes/paragon/` relative to the FTP account, which must be rooted at public_html/dev.
3. In the /dev WordPress admin: install and activate **Yoast SEO**, then activate the **Paragon** theme (Appearance > Themes).
4. Go to **Appearance > Paragon setup** and click **Run the import**. It runs in small batches and is safe to run again: it creates or updates the 80 pages, imports the photos, fills Yoast fields, copies the posts of the old blog (see "Blog" below), sets Home as the front page and Blogs (/blogs/) as the posts page, and sets pretty permalinks if none are set.
5. Check contact details under **Appearance > Customize > Paragon contact details** (WhatsApp number, phones, email, address, Facebook, map).

## Deploy to the live site

1. **One-time setup.** In cPanel, create a separate FTP account whose directory is the live WordPress folder (`public_html`). In GitHub: Settings > Environments > New environment `production`, tick **Required reviewers** and add yourself, set **Deployment branches** to `main`, then add the environment secrets `LIVE_FTP_SERVER`, `LIVE_FTP_PORT` (21), `LIVE_FTP_USERNAME`, `LIVE_FTP_PASSWORD`.
2. **Deploy.** Actions > **Deploy theme to LIVE site** > Run workflow, type `DEPLOY-LIVE`, then click **Review deployments > Approve**. It checks PHP and JSON, then uploads `paragon/` to `wp-content/themes/paragon/` and nothing else. It refuses to run from another branch, without the confirm word, or with the /dev FTP account.
3. Uploading does not switch the theme. The site changes only when Paragon is activated in Appearance > Themes.

### Rollback

Before Paragon setup changes a page or post that already exists, it saves the original (slug, title, body, parent, status, template, Elementor switch, featured image, all Yoast fields) and the reading and permalink settings. **Activating the old theme again puts all of that back** and turns the pages and posts the import added into drafts. Activating Paragon and running the import again publishes them again. Appearance > Paragon setup shows how many originals are saved.

### Elementor on the live site

While Paragon is active, the old Elementor Pro header and footer are not used (Paragon registers those locations and draws its own), and the Elementor kit's global styles apply only to pages built with Elementor, such as the ad landing pages.

## Old URLs and the live cutover

- `paragon/data/redirects.json` lists 301 redirects from old live URLs to their new pages (paths relative to the site root, so they also work on /dev). The query string is kept, so `gclid` and `utm_` tags from ads survive. Redirected old pages are left out of the Yoast sitemap.
- The ad landing pages (`/roof-waterproofing-landing-page/` and `/roof-waterproofing-landing-page-2/`) are never redirected and never touched by the importer. Give them Elementor's **Elementor Canvas** template, or the theme's **Full width (page builder)** template to keep the site header and footer.
- The blog moves onto the main site (see "Blog" below). `/blog/` redirects to `/blogs/`, and the old blog's sitemap files redirect to the main site's.
- On the live site, run the importer with the "replace the body text" box ticked, so old Elementor layouts stop showing on the imported pages.

## Blog (posts from the old blog at /blogs/)

The old blog is a separate WordPress install in the `/blogs/` folder. Paragon setup copies it into this site, so there is one site to maintain:

- Leave the box **Copy all posts... from the old blog** ticked and the old blog address as `https://paragonchemicalservices.pk/blogs/`. The importer reads the old blog's public REST API; nothing is installed there.
- It copies every post (title, slug, date, last-updated date, content, categories), downloads the featured images and in-post images into the Media Library with their alt text, and tidies the pasted HTML (inline styles, empty paragraphs, H1s inside posts).
- Yoast: each post gets the SEO title, meta description, canonical, social titles, descriptions and image, and noindex setting the old blog shows. Yoast does not publish the focus keyword, so for the original focus keywords (and Yoast's exact stored values) also upload the old blog's export file: in the old blog's admin, **Tools > Export > Posts > Download Export File**, then choose that file in Paragon setup. Without it, a focus keyword is generated from the post title. Category SEO titles and descriptions are copied too.
- Addresses do not change: the permalink structure becomes `/blogs/%postname%/` and the Blogs page is the posts page, so posts stay at `/blogs/<post>/` and categories at `/blogs/category/<category>/`. No redirects are needed for posts.
- Safe to run again. With "Overwrite" ticked, posts copied before are refreshed from the old blog; untick it to keep edits made on the new site.

**Live cutover for the blog** (only with Faraz's go-ahead): with the theme active on the main site, run Paragon setup there (it reads the old blog while it is still online), check a few posts, then rename the `/blogs/` folder in File Manager (for example to `blogs-old`). From that moment the main site answers every `/blogs/...` address. Keep the renamed folder until Search Console shows the posts indexed under the main site's sitemap.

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
