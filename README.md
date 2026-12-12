# Abahiriwe: The Heroes of Service

WordPress theme for [abahiriwe.com](https://abahiriwe.com), a Teebah Media Village platform that discovers, documents and celebrates people who keep serving well against all odds.

This repository **is the theme**. Hostinger deploys it into `public_html/wp-content/themes/abahiriwe`.

## What it does

- **News-style homepage**: featured story, "Join the community" box, topics bar, latest stories, Heroes Award band, calls to write.
- **Story page in the wikiHow style**: title card, share buttons (WhatsApp, Facebook, X, copy link), Download PDF (print), "The impossible mission" box, a journey map, and each part of the hero's journey as a numbered card. Part 3 (The Obstacles) is shown in red; Part 7 (The Lesson) in purple.
- **Contributor accounts on the front end (`/write/`)**: people who are not signed in see *Create account / Sign in* on the write page itself, never a WordPress screen. Sign-up asks for full name, email, WhatsApp number, district, what they do (optional), password and newsletter edition, then signs them in and opens the story form. Details are stored on the user (`ab_phone`, `ab_district`, `ab_job`, `ab_lang`, `ab_nl_edition`, `ab_agreed_at`) and shown as columns under **Users**. Contributors are sent from wp-admin back to `/write/` and get no toolbar; WordPress's own sign-up screen redirects to `/write/`. Code: `inc/accounts.php`, `template-parts/account-gate.php`.
- **Contributors' newsletter (MailPoet)**: two separately written editions, each its own MailPoet list, created automatically: **Higher Self Room** (English) and **Ubwami bw'Abahiriwe** (Kinyarwanda). Every new account joins the edition they pick. If MailPoet's sign-up confirmation is on, MailPoet first emails a confirmation link.
- **Simple story form at `/write/`** (signed-in contributors): a Google-Form-like page in 4 short steps, in English or Kinyarwanda, made for phones. 1) Who is the hero (name, job, district, area of service, one required photo). 2) The impossible mission. 3) Tell us more, all optional (YouTube film link, up to 4 more photos, calling, struggle, how they do it, witness quote, lesson). 4) About you (prefilled from the account, optional title, three consent boxes). Big phone photos are shrunk in the browser; the server accepts only real JPG/PNG/WebP up to 10 MB. Each submission becomes a **pending** story by that contributor, laid out in the 7-part template. Admin and editors get an email with the sender's contact. Spam protection: honeypot, signed time token, rate limits. The page is never cached. Code: `inc/submit.php`, `page-write.php`, `assets/submit.*`.
- **Wikipedia-style accounts**: anyone can sign up and becomes a *Contributor*. Contributors write and add photos, then click **Submit for review**. Editors get an email, review, and publish. The writer gets an email when the story is live.
- **7-part template**: every new story opens with the 7 parts already in place (The Hero, The Calling, The Obstacles, The Struggle, How They Do It, The Witness, The Lesson). Each H2 heading becomes a numbered part on the page.
- **Hero details box** under the editor: hero name and role, place, film link, story language, link to the other-language version, and a consent checkbox.
- **English and Kinyarwanda** interface switch (EN | RW). Kinyarwanda strings in `inc/i18n.php` are a first draft for a native speaker to check.
- **Ad slots** (Appearance → Widgets): header, homepage, story sidebar, inside stories. Paste AdSense or sponsor code in a Custom HTML widget. Empty slots are hidden.
- **Publishing from other apps (e.g. Wamenta)**: stories can be sent with the WordPress REST API (`POST /wp-json/wp/v2/posts`) signed in as the writer with an Application Password. Contributors can only create stories "pending review". Hero details are writable as `meta` fields, plus `ab_source_url` for the original link.
- **Old Creators competition page** is kept unchanged in `creators/index.html` and served at `abahiriwe.com/creators`.

## Setting it up on Hostinger (one time)

1. hPanel → Websites → abahiriwe.com → **Advanced → Git**: remove the current deployment (so it no longer writes into `public_html`).
2. hPanel → **Auto Installer → WordPress**, install on `abahiriwe.com` (replace the old files when asked). Note the admin username and password.
3. hPanel → **Advanced → Git**: add the repository again, branch `main`, **directory `public_html/wp-content/themes/abahiriwe`**, and turn on auto-deployment.
4. In WordPress admin → **Appearance → Themes**, activate **Abahiriwe**. Activation creates the pages (Home, Stories, Learn, Community, Map, Awards, Share a hero story, Creators, About, Editorial standards, Privacy, Advertise), the topics, turns on sign-up with the Contributor role, and sets the homepage.
5. If a cache plugin (LiteSpeed Cache) is active, add `ab_lang` to its "vary" cookies so English and Kinyarwanda pages are cached separately.

After that, every push to `main` updates the theme on the live site.

## Files

- `functions.php`: theme setup, helpers, ad slots
- `inc/setup.php`: one-time setup on activation
- `inc/contributors.php`: sign-up, review emails, contributor dashboard, branded login
- `inc/story.php`: 7-part template, hero details, REST fields, splitting a story into parts
- `inc/submit.php`, `page-write.php`, `assets/submit.*`: the simple story form at /write/
- `inc/i18n.php`: English and Kinyarwanda interface strings
- `front-page.php`, `single.php`, `index.php`, `page.php`, `page-creators.php`, `404.php`
- `creators/index.html`: the previous Abahiriwe Creators site
