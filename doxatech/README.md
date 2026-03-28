# Doxatech Solutions — Website

## Setup

1. Place this folder in your web server root (e.g. `wamp64/www/doxatech`)
2. Open `includes/config.php` and update:
   - `SITE_URL` — your live domain (e.g. `https://doxatech.com`)
   - `ADMIN_EMAIL` — your admin login email
   - `ADMIN_PASSWORD` — your admin password (**use password_hash() before going live**)
3. Visit `http://localhost/doxatech` in your browser

## File Structure

```
doxatech/
├── includes/
│   ├── config.php      ← Site settings, credentials, helpers
│   ├── head.php        ← HTML <head> with SEO meta tags
│   ├── nav.php         ← Site navigation
│   └── footer.php      ← Site footer
├── pages/
│   ├── about.php
│   ├── services.php
│   ├── projects.php
│   └── contact.php
├── admin/
│   ├── login.php       ← Admin login
│   ├── dashboard.php   ← Protected admin dashboard
│   └── logout.php
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   └── images/         ← Add logo.png, headshot.jpg, project images here
└── index.php           ← Homepage
```

## Adding Images

Replace placeholders by adding these files to `assets/images/`:
- `logo-placeholder.png` → your actual logo
- `headshot.jpg` → professional headshot
- `project-1.jpg`, `project-2.jpg`, `project-3.jpg` → project images

Then update the `<img>` tags in the relevant pages.

## Securing Admin Password (Before Go-Live)

In `includes/config.php`, replace plain-text password with a hash:

```php
// Generate hash once:
// echo password_hash('YourPassword', PASSWORD_DEFAULT);

define('ADMIN_PASSWORD_HASH', '$2y$10$...');  // paste hash here
```

In `admin/login.php`, change the check to:
```php
if ($email === ADMIN_EMAIL && password_verify($password, ADMIN_PASSWORD_HASH)) {
```

## Future Features

- **Blog**: Add `pages/blog.php`, `admin/blog-editor.php`, and a `blog_posts` database table
- **Booking Calendar**: Add `pages/booking.php` with a calendar library (e.g. FullCalendar)
- **Contact Form DB**: Add a `contact_submissions` table and log form entries in `pages/contact.php`
