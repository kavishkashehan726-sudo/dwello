<p align="center">
  <img src="public/images/logo-icon.svg" width="72" alt="Dwello logo">
</p>

<h1 align="center">Dwello</h1>

<p align="center">
  A simple real estate listing website built with Laravel.<br>
  EEI3347 Web Technology mini project.
</p>

---

## About the project

Dwello lets people post houses and land for sale, and browse what others have posted.
Anyone can register an account. Once logged in, a user can add a listing with a photo,
see every listing on the site, open a listing to read its full details, and edit or
delete **only their own** listings.

The site uses a custom look called **"Blueprint & Doorway"**: a deep blueprint-blue
sidebar with a warm "sun" accent colour, built on top of Bootstrap.

## Features

- **Register, log in and log out** with a hand-written `AuthController` (no starter kit such as Breeze).
- **Browse all listings**, newest first, with the owner's name on each card.
- **View one listing** with its photo, price, location, contact number and full description.
- **My Listings** page that shows only the logged-in user's own listings.
- **Add, edit and delete listings** (full CRUD) with photo upload.
- **Form validation** on every form, with error messages shown next to the fields.
- **Owner-only editing**: a `PropertyPolicy` blocks anyone else with "403 Forbidden".
- **Responsive layout**: a sidebar on desktop that becomes a slide-out menu on phones.
- **Custom SVG logo** and favicon.

## Tech stack

| Part | Used |
|------|------|
| Back end | PHP 8.2+, Laravel 12 |
| Database | MySQL / MariaDB (through XAMPP) |
| Front end | Blade templates, Bootstrap 5.3, Font Awesome 6, Google Fonts (Sora, Manrope) |
| Styling | Custom stylesheet `public/css/dwello.css` |
| Images | Laravel `public` storage disk (`php artisan storage:link`) |

## How to run it on your computer

You need **XAMPP** (for PHP and MySQL), **Composer**, and **Git**.

1. **Get the code**

   ```bash
   git clone https://github.com/kavishkashehan726-sudo/dwello.git
   cd dwello
   ```

2. **Install the PHP packages** (this creates the `vendor` folder)

   ```bash
   composer install
   ```

3. **Create your settings file** and give the app its secret key

   ```bash
   cp .env.example .env        # on Windows Command Prompt: copy .env.example .env
   php artisan key:generate
   ```

4. **Create the database.** Start Apache and MySQL in the XAMPP Control Panel, open
   <http://localhost/phpmyadmin>, and create an empty database called `dwello`.
   The `.env` file is already set to use it (user `root`, no password). Change the
   `DB_` lines in `.env` if your MySQL is set up differently.

5. **Create the tables**

   ```bash
   php artisan migrate
   ```

6. **Link the storage folder** so uploaded photos can be shown on the site

   ```bash
   php artisan storage:link
   ```

7. **(Optional) Download the background photos.** On Windows, double-click
   `download-images.bat` once. It saves free Unsplash photos into `public/images`.
   If you skip this, the pages load the same photos straight from Unsplash instead
   (see `config/dwello.php`).

8. **Start the site**

   ```bash
   php artisan serve
   ```

   Then open <http://127.0.0.1:8000> in your browser, register an account, and add your first listing.

## Where things are

| What | Where |
|------|-------|
| Web routes (all page addresses) | `routes/web.php` |
| Login, register, logout | `app/Http/Controllers/AuthController.php` |
| Listing pages and CRUD | `app/Http/Controllers/PropertyController.php` |
| "Only the owner can edit or delete" rule | `app/Policies/PropertyPolicy.php` |
| Data models | `app/Models/User.php`, `app/Models/Property.php` |
| Database table for listings | `database/migrations/*_create_properties_table.php` |
| Shared page layout (sidebar, navbar) | `resources/views/layouts/app.blade.php` |
| Login and register pages | `resources/views/auth/` |
| Listing pages (all, mine, view, add, edit) | `resources/views/properties/` |
| Home page | `resources/views/welcome.blade.php` |
| Theme stylesheet | `public/css/dwello.css` |
| Logo and images | `public/images/` |

## Pages

| Address | Page | Who can open it |
|---------|------|-----------------|
| `/` | Home page | Everyone |
| `/register`, `/login` | Create account, log in | Guests only |
| `/properties` | All listings | Logged-in users |
| `/properties/{id}` | One listing in full | Logged-in users |
| `/my-listings` | My own listings | Logged-in users |
| `/properties/create` | Add a listing | Logged-in users |
| `/properties/{id}/edit` | Edit a listing | The listing's owner only |

## Security features

- **Hashed passwords**: passwords are saved with `Hash::make` (bcrypt), never as plain text.
- **CSRF protection**: every form sends a `@csrf` token, so other sites cannot submit forms for a user.
- **Session safety**: the session ID is renewed on login, and the session is destroyed on logout.
- **Route protection**: the `auth` middleware keeps logged-out visitors away from listing pages,
  and the `guest` middleware keeps logged-in users off the login and register pages.
- **Authorization**: `PropertyPolicy` with `Gate::authorize` checks that the user owns a
  listing before it can be edited, updated or deleted.
- **Input validation**: all fields are checked on the server (required, length, number, email,
  unique email, password confirmation).
- **Safe uploads**: only JPG, JPEG or PNG images up to 2 MB are accepted, and an old photo is
  deleted when it is replaced or the listing is removed.
- **No SQL injection**: all database work goes through Eloquent, which uses prepared statements.
- **XSS protection**: Blade's `{{ }}` escapes everything a user types before it is shown.
- **Mass-assignment protection**: models only accept the fields listed in `$fillable`.

## Author

**K. H. S. Kavishka**
EEI3347 Web Technology, mini project (2026)

Background photos are from [Unsplash](https://unsplash.com/license) and are free to use.
Built with the [Laravel](https://laravel.com) framework (MIT licence).
