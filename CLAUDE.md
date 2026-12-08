# Reveri Jobs: codebase reference

> **Keep this file current.** Every change to code, config, schema, routes or deployment must update the relevant section here in the same change. Future sessions rely on this instead of re-scanning the repo. Last full scan: 2026-12-08.

## What it is

FMCG-focused job board for a client, live at `https://www.reverijobs.com`. Three audiences: **job seekers** (candidates), **companies** (employers/recruiters), **admins**. It is a customised copy of a commercial Laravel "Jobs Portal" script (the original `APP_NAME=JobPortal`, the dump is `jobsportal.sql`). Most code is vendor-script style: fat controllers, traits, little test coverage. FMCG-specific behaviour lives in data (industries, functional areas, job titles), not in code.

## Stack

| Layer | Detail |
|---|---|
| Backend | Laravel **8.74** (`composer.lock`), PHP `^8.0`. Laravel 8 has been out of security support since Jan 2023. |
| DB | MySQL/MariaDB, DB name `reveri_jobs`. **Schema is not in migrations** (only 3 exist). Source of truth: `u585176074_reveri_jobs-08_12_2026.sql` (production export, 8 Dec 2026, 71 tables, MariaDB 12.3; git-ignored, contains PII and secrets). The old `jobsportal.sql` (Sep 2021, 69 tables) is outdated. |
| Frontend | Blade views (~500), Bootstrap 3/4 era, jQuery 2.2.4 (CDN), Revolution Slider, Owl carousel, select2, TinyMCE/CKEditor. `webpack.mix.js` exists, but the site uses prebuilt files in `public/css`, `public/js`; Mix is effectively unused. |
| Blog | Separate **WordPress** install in `/blogs` (Hostinger-hosted, own DB). There is also a Laravel blog (`/blog`, `BlogController`, `blogs` table). |
| Payments | Razorpay (live, the one in use, INR), plus legacy PayU, Stripe, PayPal code paths toggled by `site_settings`. |
| Other packages | socialite (social login), jrean user-verification (email verify), no-captcha, maatwebsite/excel (admin user export), spatie/laravel-sitemap, spatie/newsletter (Mailchimp), yajra datatables, intervention/image. |
| Local dev | XAMPP at `C:\xampp\htdocs\reveri-jobs` (served from repo root via root `.htaccess` + `server.php`). A `.ddev/config.yaml` also exists (PHP 8.1, MariaDB 10.11, docroot `public`). Local URL `http://localhost/reveri-jobs/`. Local DB `reveri_jobs_prod` = the 8 Dec 2026 production export (import with `sed 's/utf8mb3/utf8/g'`, XAMPP's MariaDB 10.4 lacks utf8mb3 collation names); older `reveri_jobs` kept untouched. In that local copy `site_settings` was neutralised: `mail_driver=log` (mail goes to `storage/logs/laravel.log`; `.env` MAIL_* is ignored because the DB row wins), PayPal/Stripe/PayU off and secrets blanked, Mailchimp key blanked, reCAPTCHA set to Google's public test keys. `.env` uses the Razorpay **test** keys (live ones commented `#LIVE`); original `.env` in `.env.backup`. `storage/app/disposable.txt` must exist or every sign-up email is rejected. |
| Analytics | GA4 `G-DJSJ4YDS77` (original tag, hard-coded in `layouts/app`, keep it) plus a second GA4 property from `GA_MEASUREMENT_ID` in `.env` (production: `G-C1Q3KP55X6`), added by `includes/analytics.blade.php` as an extra `gtag('config')` on the same gtag.js; skipped when unset (leave unset locally). One-off events: flash `ga_events` (`[[name, params], ...]`) to the session on a redirect and the partial fires them on the next page; they go to both properties. Events: `sign_up`, `candidate_registration_complete`, `view_candidate_signup` (candidate tab on `/register`, which also hosts the employer form). Meta Pixel `699613372114370` hard-coded in the layout. |

## Brand & UI

- Brand palette lives in `public/css/custom-override.scss` (variables) and its compiled `custom-override.css`, loaded after `main.css`: purple `#5e3079` (primary, buttons, active states), green `#62BB46` (accents, page-title breadcrumb, card underline), charcoal `#404041` (text, footer), tint `#ebf2ea`. The template's own colours in `main.css` were replaced in place on 2026-12-08 (`#5e2dfa`, `#2166a4`, `#00b1f1`, `#007bff` → purple `#5e3079`; `#17d27c` → green-dark `#3d7f29`; global `a` colour purple). Use git to see the originals. Don't reintroduce those hex values.
- There is no Sass build in the repo: edit the `.scss` and mirror the same rules into the `.css` by hand (the `.css.map` is stale).
- Cache busting: Apache sends no cache headers, so browsers keep old CSS. `layouts/app` links `main.css` and `custom-override.css` with `?v={filemtime}`, so edits show on a normal reload. Other stylesheets/scripts have no version; add the same `?v=` if you change them.
- Design tokens are CSS variables on `:root` in `custom-override` (`--ink`, `--text`, `--muted`, `--purple`, `--purple-dark`, `--green`, `--green-dark`, `--tint`, `--line`, `--radius`, `--section-y`, `--title-gap`). Use them for new rules.
- Inner pages: block "Site polish" at the end of `custom-override` styles the shared template components once for every front page: `.listpgWraper` background/padding, one card surface (`.sidebar`, `.usernavwrap`, `.profbox`, `.job-header`, `.searchList li`, company cards, non-auth `.userccount`), Montserrat card headings, 48px form fields with purple focus ring (incl. select2), purple primary / purple outline secondary buttons (report stays red), small logos in `.searchList` rows, dashboard menu active state, FAQ, footer heading size on phones. Prefer extending this block over per-view `<style>`.
- Dashboard menus (`includes/user_dashboard_menu`, `includes/company_dashboard_menu`): the active item is set by a small script in `layouts/app` (link href equals current URL → `li.active` + `aria-current`). The company menu used to hard-code Dashboard as active.
- Empty lists: `includes/empty_state` (`title`, optional `text`) renders an `li.empty-state` inside `ul.searchList`; used by jobs list, applied/favourite jobs, posted jobs, applications, suggested candidates, unlocked users, followings/followers.
- Fonts: Montserrat (headings) and Open Sans (body), imported at the top of `main.css`.
- White text on brand green is only ~2.4:1, so buttons and links use purple; green is for large/decorative use.
- Auth card: `.userccount.auth` (login, register) is the polished, brand-scoped form style (48px fields, purple focus ring, segmented Candidate/Employer switch, 150ms transitions, `prefers-reduced-motion` respected). Other `.userccount` pages are still the template look; add the `auth` class to bring a form page in line.
- Page title band: `includes/inner_page_title` (used by ~64 front views) renders the purple band with the page `h1`, a semantic breadcrumb (`nav > ol`, `aria-current`) and `BreadcrumbList` JSON-LD. Pass `'breadcrumbs' => [label => url]` for middle crumbs; Home and the current page are added automatically. Job detail and company detail now use the job title / company name as `h1` (was the generic "Job Detail" / "Company Detail") with Jobs / Companies as the middle crumb. Current crumb uses light green `#b4e09f` (brand green on purple is under 4.5:1).
- Home page (`welcome.blade.php`): sections are wrapped in `<main class="home">`; all home styles are a flat CSS block "Home page polish" at the end of `custom-override.scss/.css`, scoped to `.home` with CSS variables (`--section-y` 88px desktop / 56px mobile, `--title-gap`, `--ink #232326`, `--green-dark #3d7f29` for green text and the newsletter band so white/green text passes contrast). One `h1` (hero, in `includes/search_form`), section titles are `h2`. Featured jobs, latest jobs, browse-by and testimonials are hidden when empty (`@if(count(...))` in `welcome`). Scroll entrance: small inline script in `welcome` adds `.reveal`/`.in` via IntersectionObserver only when supported and motion is allowed (content stays visible otherwise).
- Candidate/Employer switch: `resources/views/auth/partials/usertype_tabs.blade.php`, shared by login and register. Initial tab = `old('candidate_or_employer')`, then `?usertype=employer|candidate`, else candidate. Clicking updates the URL (`replaceState`) and the cross-links (`data-usertype-link`), and fires `$(document).trigger('usertype:change', type)` for page hooks (register uses it for the `view_candidate_signup` GA event). No localStorage.

## Directory map

```
app/                      Eloquent models live directly here (App\User, App\Job, App\Company, ...)
  Http/Controllers/       Front controllers; Admin/, Company/, Job/, Auth/ subfolders
  Http/Requests/          Form requests (Front/ for public forms)
  Traits/                 Most business logic: FetchJobs, JobTrait, CompanyPackageTrait,
                          JobSeekerPackageTrait, Profile*Trait, Cron, ShareToLayout ...
  Helpers/                DataArrayHelper (dropdown data), ImageUploadingHelper, MiscHelper
  Events/ Listeners/ Mail/ Registration, job posted, job applied emails
  Providers/CustomConfigServiceProvider.php  loads mail/captcha/social config from DB
  Console/Kernel.php      scheduler: queue:work every 5 min, daily package-validity check
routes/web.php            front routes + includes routes/front_routes/*.php
routes/admin.php          /admin/* + includes routes/admin_routes/*.php
resources/views/          layouts/app.blade.php (front layout), includes/, job/, company/,
                          user/, admin/ (separate Metronic-style admin theme)
resources/lang/           en/, ar.json, es.json, ur.json (RTL supported via session localeDir)
public/                   web assets AND user uploads (cvs/, company_logos/, user_images/,
                          slider_images/, tinymce_images/, project_images/ ...)
blogs/                    WordPress
docs/                     reverijobs-registration-flows.drawio (candidate + employer flows and field lists,
                          updated 2026-12-08 for the approval flow), local-test-accounts.md, ui-polish/ screenshots
jobsportal.sql            DB dump (5.9 MB), committed
```

## Auth model

Three separate guards/tables:

| Guard | Table | Login | Notes |
|---|---|---|---|
| `web` | `users` | `/login`, `/register` (Laravel `Auth::routes()`) | Job seekers. Email verification via jrean. Socialite: `/login/jobseeker/{provider}` |
| `company` | `companies` | `/company/login`, `/company/register` | Employers. Middleware `company`, `company.guest`, `checkCompanyProfileCompleted` (forces profile completion, `is_profile_completed=1`). Socialite: `/login/employer/{provider}` |
| `admin` | `admins` | `/admin/login` | Roles `SUP_ADM`, `SUB_ADM` via `checkAdminRoles` + `allowed_roles` route option |

Most front controllers set auth in their constructor (`$this->middleware(...)`), not in route files. Check the controller before assuming a route is public or protected.

## Routes (front)

Main public/SEO pages:

- `/` home (`IndexController@index`, SEO row `front_index_page` from `seo` table)
- `/jobs` search/listing (`Job\JobController@jobsBySearch`, filters via query string arrays)
- `/job/{slug}` job detail; slug = `Str::slug(title)-{id}`
- `/companies`, `/company/{slug}` company listing/detail
- `/blog`, `/blog/{slug}`, `/blog/category/{blog}`, `/blog/search` (Laravel blog); `/blogs/*` is WordPress
- `/cms/{slug}`, `/about-us`, `/terms_conditions`, `/recruiter-terms`, `/payment-policy`, `/terms-of-use`, `/faq`, `/contact-us`, `/head-hunting`

Seeker (auth `web`): `/home`, `/my-profile`, `/apply/{slug}`, `/my-job-applications`, `/my-favourite-jobs`, `/my-followings`, `/my-messages`, `/my-alerts`, plus ~50 AJAX profile endpoints in `front_routes/site_user.php` (CV, projects, experience, education, skills, languages).

Company (auth `company`): `/company-home`, `/company-profile`, `/post-job`, `/posted-jobs`, `/edit-front-job/{id}`, `/list-applied-users/{job_id}`, `/list-suggested-candidates/{job_id}`, `/applicant-profile/{id}`, `/user-profile/{id}`, `/job-seekers` (CV search), `/unlock/{user}`, `/unloced-seekers` (sic), `/company-packages`, `/company-messages`, `/company-transaction`.

Payments: `/razorpay-pay` (POST, creates order) then `/razorpay-view` then `/razorpay-payment` (POST, verifies by fetching payment from API). Legacy: `front_routes/order.php` (PayPal, Stripe, PayU).

Ops endpoints (all **public, no auth**): `/clear-cache`, `/sitemap-generate`, `/check-package-validity`, `/cronjob/send-alerts`.

Admin (`/admin/*`): CRUD for every lookup table (`routes/admin_routes/*.php`), users, companies, jobs, packages, SEO, CMS, FAQ, sliders, testimonials, videos, site settings, blog, head-hunting leads, user export to Excel.

## Data model (core)

- `users`: seeker profile (personal, location, salary, `package_*`, `jobs_quota`, `is_immediate_available`). `industry_id` and `functional_area_id` are **varchar comma-separated lists** in production (multi-select), not single ints. `is_active` = admin approval flag for candidates.
- `companies`: employer profile + two package tracks: job-posting package (`package_id`, `jobs_quota`, `availed_jobs_quota`, dates) and CV-search package (`cvs_package_id`, `cvs_quota`, `availed_cvs_quota`, `availed_cvs_ids` comma string). Also `package_detail` (JSON of purchased industry/functional area/job position).
- `jobs`: belongs to company; FKs to country/state/city, career_level, salary_period, functional_area, job_type, job_shift, gender, degree_level, job_experience; `is_active`, `is_featured`, `expiry_date`, `slug`. Skills via `manage_job_skills`.
- `job_apply` (user_id, job_id, cv_id, salaries), `favourites_job`, `favourites_company`, `favourite_applicants`, `suggested_request`, `unlocked_users` (company_id + comma-string of user ids).
- Profile: `profile_cvs`, `profile_educations` (+ `_major_subjects`), `profile_experiences`, `profile_languages`, `profile_projects`, `profile_skills`, `profile_summaries`.
- Messaging: `company_messages`, `applicant_messages`, `user_messages`.
- Commerce: `packages` (`package_for`: `job_seeker` / `employer` / other), `rozorpay_orders` (sic), `payu_transactions`.
- Content/SEO: `seo` (per-page title/description/keywords by `page_title` key), `cms`, `cms_content`, `blogs`, `blog_categories`, `faqs`, `sliders`, `testimonials`, `videos`.
- Lookups (multi-language via `lang` column + `LangScope`/`IsActiveScope`/`OrderByScope`): countries, states, cities, industries, functional_areas, job_titles, job_skills, job_types, job_shifts, career_levels, degree_levels/types, major_subjects, languages, genders, marital_statuses, ownership_types, result_types, salary_periods.
- `site_settings`: single row **id 1272**; `terms` is `varchar(1000)`, rendered raw on `/terms_conditions` (hard-coded in `CustomConfigServiceProvider`, app fails to boot without it). Holds mail SMTP creds, captcha, social login keys, payment toggles/keys, ad slots, social links.

**Schema drift:** the 2026-12-08 production export contains everything the code uses (`head_hunting`, `rozorpay_orders`, `jobs/companies.seo_*`, `companies.is_profile_completed/package_detail`, `packages.num_*`), so import that one, not `jobsportal.sql`. Add new schema changes as migrations.

## Key flows

- **Seeker registration (redone 2026-12-08)**:
  1. `/register` candidate tab: name (split into first/last on first space), email, mobile (`mobile_num`, Indian 10-digit, unique), password (min 8, confirmed), terms, Google reCAPTCHA v3 checked server-side (see Captcha below). `Auth\RegisterController@register` creates the user with `is_active = 0`, logs them in, sends no verification email (users are created `verified = 1`; admins approve each candidate), redirects to step 2. Social sign-ups are also created with `is_active = 0`.
  2. `/register/profile` (`Auth\RegisterProfileController`, view `auth/register_profile`): qualification (`degree_level_id` → `profile_educations` row), industries + functional areas (multi, stored comma-separated on `users`), years of experience (`job_experience_id`), skills (`profile_skills`), expected salary (INR), CV (pdf/doc/docx ≤5 MB → `profile_cvs`, default; still saved under `public/cvs`). Form is shown only while `industry_id` is empty and the user is inactive. On submit fires `UserRegistered` (admin email) and redirects to:
  3. `/register/pending` "registration received, awaiting approval" (noindex).
  4. Approval = admin sets `is_active = 1` (existing toggle or user edit). `User::booted()` `updated` hook emails the candidate (`UserApprovedMailable`, view `emails/user_approved_message`) whenever `is_active` flips to 1.
  - Admin: `User::pendingApproval()` scope (inactive + `industry_id` filled). Dashboard tile "Pending Approvals" (replaced "Todays Users") links to `/admin/list-users?status=pending`; the users list has a status filter (`status=pending`, also applied to export).
  - Gate: middleware `candidate.approved` (`RedirectIfCandidateNotApproved`) on `HomeController`, `UserController`, `Job\JobController`, `Job\SeekerSendController` sends inactive candidates to step 2 or 3. Employer CV search already filters `users.is_active = 1`.
- **Captcha (2026-12-08)**: every front captcha is invisible reCAPTCHA **v3**. Shared partial `includes/recaptcha_v3` (include once per page) loads `api.js?render={sitekey}` and handles submit of any `form[data-recaptcha-action]`: `reportValidity()`, token for that action into the form's hidden `g-recaptcha-response` input, native submit. Actions: `candidate_signup`, `employer_signup` (`/register`), `report_abuse`, `report_abuse_company`, `email_to_friend` (`contact/*_page` views). Server: `App\Rules\RecaptchaV3($action)` in the matching form requests (`UserFrontRegisterFormRequest`, `CompanyFrontRegisterFormRequest`, `Front\ReportAbuseFormRequest`, `Front\ReportAbuseCompanyFormRequest`, `Front\EmailToFriendFormRequest`) calls siteverify and requires success, matching action, hostname = request host and score >= `config('captcha.score')` (`RECAPTCHA_MIN_SCORE`, default 0.5). Keys: the single pair in Site settings › Captcha (`site_settings.nocaptcha_sitekey/secret`), must be **v3** keys. No v2 widget or `NoCaptcha::renderJs()` remains (the layout no longer loads it; the contact page's v2 widget was already commented out). `Company\CompanyController@sendContactForm` / `CompaniesController@sendContactForm` still use the v2 `captcha` rule, but no live form posts there (the JS in `company/detail` and `company/listing` targets a `#send-company-message-form` that doesn't exist; `CompaniesController@sendContactForm` has no route). Locally Google's v2 test keys are set, so every v3 check fails.
- Apply at `/apply/{slug}` (picks a CV), fires `JobApplied` (mails company + seeker).
- **Employer registration**: `/company/register`, then forced to complete profile (`checkCompanyProfileCompleted`). Posting a job requires a valid quota when `site_settings.is_company_package_active` is on; otherwise redirected to packages. Flow diagrams: `docs/reverijobs-registration-flows.drawio`.
- **Buying a package (Razorpay)**: AJAX POST `/razorpay-pay` with `package_id` (+ industry/functional area/job position selections) creates a `rozorpay_orders` row and Razorpay order; `/razorpay-view` shows checkout; `/razorpay-payment` fetches the payment, checks amount + captured, then applies the package with `CompanyPackageTrait` (`order_type` `job_seeker` → job-posting package, `employer` → CV-search package, else both). Naming is confusing: `job_seeker` packages are bought by companies here.
- **CV search/unlock**: company searches `/job-seekers`, unlocks a candidate via GET `/unlock/{user}` (adds to `availed_cvs_ids`, increments `availed_cvs_quota`).
- **Job alerts**: seekers subscribe (`/subscribe-alert`), cron hits `/cronjob/send-alerts` (`AlertCronController`).
- **Package expiry**: scheduler calls route `check-package-validity` daily via custom `route:call` command.

## SEO setup (current state)

- Layout `layouts/app.blade.php` outputs `<title>Reveri Jobs | {seo_title}</title>`, meta description and keywords from a `$seo` object (falls back to site name). Views that `@push('metadetails')` their own `<title>` (home, `job/list`, `about_us`, `contact`, `terms`, `company/listing`) now suppress the layout's title and description (fixed 2026-12-08, previously duplicate tags).
- `$seo` sources: `seo` table (admin-editable per page), per-job/company `seo_title`/`seo_description`/`seo_tags`, otherwise generated by `getSEO()` from filters.
- Meta description is echoed unescaped (`{!! !!}`).
- `BreadcrumbList` JSON-LD is output by `includes/inner_page_title` (2026-12-08).
- **Missing:** canonical tags, Open Graph/Twitter cards, `JobPosting` JSON-LD (needed for Google for Jobs, the biggest SEO lever for a job board), `robots.txt`, noindex on faceted/filter URLs, hreflang for the multi-language setup.
- Sitemaps: static `sitemap.xml` files in repo root, `public/`, `public/site/`, `storage/` (third-party generator, 2023, out of date). `/sitemap-generate` crawls the live site with spatie/sitemap into `public/sitemap.xml`; not scheduled.
- `<meta name="keywords">` is ignored by Google; low priority.

## Config & environment

- `.env` (gitignored) holds DB, Razorpay **live** keys, PayU (test mode), SMTP (rediffmailpro). `APP_DEBUG=true` locally; confirm it is `false` in production.
- Mail, captcha, social login and Stripe/PayPal settings are loaded **from `site_settings` at boot**, overriding `.env`/config. `config('services')` is **merged** with the DB values (mailgun/ses/social), not replaced, so keys added to `config/services.php` (e.g. `google_analytics`) survive. Before 2026-12-08 it was replaced twice, which also wiped mailgun/ses.
- Razorpay keys are read with `env()` inside `RazorpayPaymentController`. After `php artisan config:cache` (which `/clear-cache` runs) `env()` returns null and payments break. Move to `config/services.php` before caching config.
- Queue driver `sync`; cache/session `file`.

## Risks and known issues (prioritised)

1. **Secrets in git**: `blogs/wp-config.php` (production WordPress DB name/user/password, salts) and `blogs/.private/config.json` are committed. Rotate and untrack.
2. **IDOR / authorization gaps**:
   - Seeker profile endpoints take `{id}`/`{user_id}` from the URL (e.g. `store-front-profile-cv/{id}`) and do not check that it equals the logged-in user.
   - `listAppliedUsers($job_id)` and `applicantProfile($application_id)` don't check that the job belongs to the logged-in company.
   - `/unlock/{user}` (GET) does not check remaining CV quota, so a company can unlock unlimited candidates.
3. **Public ops routes**: `/clear-cache` (also runs `config:cache`, which breaks Razorpay, see above), `/sitemap-generate`, `/check-package-validity`, `/cronjob/send-alerts`. No auth or secret.
4. **Uploads**: CVs and images are stored under `public/` (`public/cvs` etc.), so they are directly downloadable by URL. Front TinyMCE upload (`/tinymce-image_upload-front`) has auth commented out. `public/slider_images/` contains `.sql` dumps and `public/company_logos/` a `.txt`, so earlier upload validation let non-images through. CKEditor `imageuploader` plugin is present in `public/ckeditor/plugins`.
5. **Razorpay**: no signature verification (relies on API fetch + amount match, acceptable), but a successful order is not marked consumed before the check, so replaying the same `razorpay_payment_id` can re-apply a package; the package is applied to whichever company is logged in, not the order's `company_id`.
6. **EOL platform**: Laravel 8 and PHP 8.0 are past security support. Upgrade path is Laravel 9, then 10/11.
7. **Broken routes**: `/terms-of-use` (`CmsController@termsOfUse` does not exist) and `/cms/terms-of-use` (no such CMS row) return 500. Register now links to `/terms_conditions` (candidate) and `/recruiter-terms` (employer). `/head-hunting` 500s for guests (`company_dashboard_menu` assumes a logged-in company).
8. **Repo hygiene**: committed `jobsportal.sql` (may contain real PII), `check.php.txt`, `abc.php.txt`, `.DS_Store`, `public/error_log`, `terms.blade.php.bak`, `search_form.blade - Copy.php`; WordPress core (~8.7k files) tracked in the same repo.
8. `config/logging.php` is missing, so every log write first emits an EMERGENCY "Log [] is not defined" line (falls back to the emergency logger, still writes `storage/logs/laravel.log`).
9. `APP_NAME=JobPortal` in `.env`; other mailables and `vendor/mail` templates still put `config('app.name')` in subjects/footers. Candidate emails use `mail.from.name` (site_settings) instead.
10. Hard-coded `site_settings` id 1272 and hard-coded analytics IDs (GA4 `G-DJSJ4YDS77`, Meta Pixel).

## Working conventions

- Add new schema changes as **migrations** (don't edit the dump).
- Put new auth checks in controllers next to the existing `$this->middleware()` calls, or as route middleware; use the correct guard (`Auth::guard('company')` for employers).
- Business logic usually goes in the matching `app/Traits/*Trait.php`; dropdown data in `Helpers/DataArrayHelper.php`.
- Front pages extend `layouts.app` and pass `$seo`; don't push a second `<title>` via `metadetails`.
- Git: branch `main`, 3 commits; `docs/` and this file are untracked. Don't commit `.env` or any `*.sql` export (`*.sql` is git-ignored; `jobsportal.sql` is still tracked from before).

## Change log

- 2026-12-08: Initial reference written from a full scan. No code changed.
- 2026-12-08: Candidate registration redone (sign-up → profile form → pending → admin approval), see Key flows. Server-side reCAPTCHA on candidate sign-up (employer form still uses client-only Firebase captcha). Schema notes updated from the production export; `*.sql` git-ignored.
- 2026-12-08: Second GA4 property via `GA_MEASUREMENT_ID` (original tag kept), candidate funnel events added (see Stack › Analytics). `CustomConfigServiceProvider` now merges `services` config instead of overwriting it.
- 2026-12-08: Admin pending-approval filter and dashboard tile.
- 2026-12-08: Register/login polish (brand colours on the auth card) and Candidate/Employer tab fix: the old register script remembered the tab in localStorage and hid the other tab, so after logout you could not switch; `?usertype=` was ignored. See Brand & UI. `view_candidate_signup` now also fires when the candidate form is the initial tab on page load, not only on click.
- 2026-12-08: Candidate email subjects (registered/approved) use `mail.from.name` instead of APP_NAME; jrean verification template no longer depends on who is logged in (picks the user/company route from the model type); sign-up no longer sends the verification email.
- 2026-12-08: Breadcrumb/page-title band restyled (flex layout, readable current crumb, mobile wrap), semantic breadcrumb markup and `BreadcrumbList` JSON-LD; real `h1` on job/company detail; register terms links fixed (both previously 500).
- 2026-12-08: Home page polish (spacing/type scale, brand colours, one job-card style, real `h1`/`h2` hierarchy, empty sections hidden, scroll entrance), "Post a Job" CTA opens the employer tab, newsletter fields labelled. Layout no longer outputs a second `<title>`/description when a view pushes its own. Note: production data has 0 unexpired jobs (latest expiry 2026-07-31) and 0 testimonials, so those home sections are currently hidden.
- 2026-12-08: Site-wide polish of customer pages (public, candidate, employer): template colours recoloured in `main.css`, tokens moved to `:root`, "Site polish" block, dashboard menu active state, empty states, readable dashboard notices (`alert-warning` instead of pink text), Edit Profile icon fixed. Before/after screenshots in `docs/ui-polish/`. Local test logins in `docs/local-test-accounts.md` (local DB only).
- 2026-12-08: Employer CV search (`/job-seekers`) no longer 500s when a candidate has no career level or an empty/unknown industry id (`user/list.blade.php` uses `?->`).
- 2026-12-08: reCAPTCHA v3 on both sign-up forms, report abuse (job, company) and email to friend via shared `includes/recaptcha_v3` (see Key flows › Captcha). Firebase captcha removed, layout no longer loads the v2 script.
- 2026-12-08: Admin Site settings › Terms fixed: the tab pane had `id="terms"` (same as the textarea, and TinyMCE's `#terms` selector), so TinyMCE also wrapped the pane and posted its HTML (the whole form markup) as `terms`; the textarea's name and label were the stored value. Each save nested it again until "Data too long for column 'terms'". Tab id is now `terms_tab`, textarea name `terms`. Stored value needs a one-off reset (export: 231 chars, one nesting level, no real terms text).
- 2026-12-08: `docs/reverijobs-registration-flows.drawio` updated: candidate flow and field list redrawn for the two-step sign-up, pending page and admin approval; employer flow notes the shared tab and the CV search approval filter. Keep it in step with registration changes.
