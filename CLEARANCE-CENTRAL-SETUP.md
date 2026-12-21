# UPGRADE TO THE NEW DESIGN (you already have the first version running)

1. Copy everything in this overlay over your project and choose **Replace**.
2. Install the new front-end packages (icons + the WYSIWYG editor):
```
npm install lucide-vue-next @tiptap/vue-3@^2 @tiptap/pm@^2 @tiptap/starter-kit@^2 @tiptap/extension-image@^2 @tiptap/extension-link@^2 @tiptap/extension-underline@^2 @tiptap/extension-placeholder@^2 @tiptap/extension-youtube@^2
```
3. Update the database and load the new content (safe: it does not touch users or applications):
```
php artisan migrate
php artisan db:seed --class=DesignUpgradeSeeder
php artisan optimize:clear
```
4. Make your own account an administrator (fixes the 403 on /admin):
```
php artisan admin:make you@example.com
```
   Use the email you registered with. Then sign in: an **Admin** button now appears in the top bar of the website.
5. Restart `npm run dev`.

If you prefer a clean slate instead: `php artisan migrate:fresh --seed` then `php artisan legacy:import` (this wipes local users and applications).

---

# Clearance Central - overlay setup

This folder is an **overlay**: its folders already sit at their final paths (`app/`, `routes/`, `resources/`, `database/`, ...).
You copy it over a fresh Laravel project and let it replace the default files.

## 1. Create a fresh Laravel project
```
composer create-project laravel/laravel clearance-central
cd clearance-central
```
(If you use the Laravel installer, choose **no starter kit**, SQLite, and any test framework.)

## 2. Paste the overlay
Copy **everything inside this overlay folder** into the project root and choose **Replace / Overwrite** when asked
(it replaces `bootstrap/app.php`, `routes/web.php`, `vite.config.js`, `public/.htaccess`, the CSS/JS, `User.php`, etc.).

## 3. Install the extra packages
```
composer require inertiajs/inertia-laravel
npm install
npm install vue @vitejs/plugin-vue @inertiajs/vue3 flag-icons
```

## 4. (Optional) set your admin login before seeding - add to `.env`
```
ADMIN_EMAIL=you@example.com
ADMIN_PASSWORD=choose-a-strong-password
```
If you skip this, the seeder prints a random password in the terminal.

## 5. Build the database, import the old site, link storage
```
php artisan migrate:fresh --seed
php artisan legacy:import
php artisan storage:link
```

## 6. Run it (two terminals)
```
php artisan serve
npm run dev
```
Open http://127.0.0.1:8000 - sign in at `/login`, admin lives at `/admin`.

## Old images (optional but recommended)
Copy the old site's `wp-content/uploads` folder to `public/wp-content/uploads`. Image links in the migrated content then
resolve on the new site with the same URLs.

## Email
Emails are written to `storage/logs/laravel.log` until you set real `MAIL_*` values in `.env`.
Admin notifications go to Settings > Contact details > "New application notifications go to".

## Going live
Run `npm run build` locally and upload the project including `public/build`. Point the domain at `public/`.
Use a MySQL database in `.env` on the server, then `php artisan migrate --seed` and `php artisan legacy:import`.

## What is where
- Public site (server-rendered Blade, SEO safe): `resources/views/site`, `app/Http/Controllers/SiteController.php`
- Application wizard, portal, admin (Inertia + Vue): `resources/js/Pages`
- Everything editable in the admin is declared in `app/Admin/Registry.php` (add a block there to add a new editable thing)
- Old WordPress data: `database/seeders/data/*.json` + `legacy/` (personal data: keep out of git)

## Known placeholders to review with the client
- Home page copy: the hero text and the four "steps" were not in the WordPress export. Edit hero text in Settings > Home page.
- WhatsApp number (seeded as the primary number), social URLs, home meta description.
- "Careers" / "Compliances" footer links are seeded inactive (no pages exist).
- Redirect targets for /cart, /checkout, /my-account, /shop (Admin > Redirects).

## If Inertia 3 gives trouble
This was tested against the current Inertia packages. If you hit an incompatibility, pin the previous major:
`composer require inertiajs/inertia-laravel:^2` and `npm install @inertiajs/vue3@^2`.
