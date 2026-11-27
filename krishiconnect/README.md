# KrishiConnect

**Connecting Farmers Directly to Buyers, Empowering Agriculture.**
A web-based farmer-to-buyer agricultural marketplace for Bangladesh. Individual academic project for the Web Programming course (Metropolitan University, Dept. of SWE).

| | |
|---|---|
| Backend | PHP **Laravel 12** (MVC, Eloquent, Form Requests, Policies, middleware) |
| Frontend | HTML5, CSS3, **Bootstrap 5**, JavaScript (Blade views) |
| Database | **MySQL** (SQLite is used for local quick-start and automated tests) |

## Features (MVP, per the proposal)

- **Three roles** – farmer, buyer, administrator – enforced by `role` middleware and policies.
- **Auth** – register (farmer/buyer only), login/logout, password reset by e-mail link, deactivated accounts blocked, session regenerated on login.
- **Profiles** – edit details, optional photo, change password.
- **Listings** – farmers create/edit/deactivate listings with up to 4 validated images (JPG/PNG/WebP, 2 MB), stored on the public disk with random names; listings with requests are deactivated, never hard-deleted.
- **Catalogue** – keyword search, category/division/district/price filters, sorting, pagination (12/page) with filters preserved.
- **Purchase requests** – quantity + message, one pending request per buyer/listing, status lifecycle `pending → accepted/rejected/cancelled`, `accepted → completed`, invalid transitions refused; farmer contact is revealed only after acceptance.
- **In-app notifications** with unread bell counter.
- **Dashboards** for farmer, buyer and admin.
- **Moderation** – users can report listings; admin dismisses, suspends the listing or deactivates the account; manage users and categories (a category in use cannot be deleted).

## Setup

Requirements: PHP 8.2+ (with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`), Composer, MySQL 8.

```bash
cd krishiconnect
composer install
cp .env.example .env
php artisan key:generate
```

Create a database named `krishiconnect`, then set `DB_USERNAME` / `DB_PASSWORD` in `.env`.
(For a zero-setup try-out set `DB_CONNECTION=sqlite` and create an empty `database/database.sqlite`.)

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Open <http://127.0.0.1:8000>.

### Demo accounts (created by the seeders, password `password`)

| Role | Email |
|---|---|
| Admin | `admin@krishiconnect.test` |
| Farmer | `farmer1@krishiconnect.test` (also `farmer2`, `farmer3`) |
| Buyer | `buyer1@krishiconnect.test` (also `buyer2`) |

> Change or remove these accounts before any real deployment. Password-reset e-mails are written to `storage/logs/laravel.log` (`MAIL_MAILER=log`).

## Tests

```bash
php artisan test
```

49 feature/unit tests cover the proposal's test cases TC-01 … TC-20 (registration, login, deactivated users, role authorization, listing CRUD, image upload rules, search/filter, request lifecycle, notifications, reports, category rules, XSS and SQL-injection checks). The suite runs on in-memory SQLite and needs the `gd` PHP extension for fake image uploads.

## Project structure

```
app/Http/Controllers      Public, Auth, Farmer, Buyer, Admin controllers
app/Http/Middleware       EnsureRole, EnsureUserIsActive
app/Http/Requests         Form Request validation classes
app/Models                User, Category, Listing, ListingImage, PurchaseRequest, Notification, Report
app/Policies              ListingPolicy, PurchaseRequestPolicy
database/migrations       7 tables (users extended + 6 new)
database/seeders          Categories, admin, demo data
resources/views           Blade layouts, components and pages
public/css, public/js     Green theme and client-side enhancements
tests/Feature             Automated tests
```

## Database (ER overview)

```mermaid
erDiagram
  USERS ||--o{ LISTINGS : "posts (farmer)"
  USERS ||--o{ PURCHASE_REQUESTS : "submits (buyer)"
  USERS ||--o{ NOTIFICATIONS : receives
  USERS ||--o{ REPORTS : files
  CATEGORIES ||--o{ LISTINGS : classifies
  LISTINGS ||--o{ LISTING_IMAGES : has
  LISTINGS ||--o{ PURCHASE_REQUESTS : receives
  LISTINGS ||--o{ REPORTS : "reported in"
```

## Out of scope (see proposal, Chapter 14.2)

Payments, delivery tracking, AI recommendations, live market-price APIs, native mobile apps, real-time chat.
