# FashionHub Studio

## Moderne Laravel webshop gemaakt voor examen Backend Web

## Projectbeschrijving

FashionHub Studio is een full-stack Laravel webshop.  
Bezoekers ontdekken en bekijken producten; ingelogde klanten beheren profiel en bestellingen; admins beheren producten, orders, nieuws, FAQ en contactberichten — allemaal op één dashboard.

Stappen voor de gebruiker:

1. _Shoppen_ → productenlijst, zoeken, detailpagina.
2. _Winkelmand & Checkout_ → toevoegen, bijwerken, plaatsen.
3. _Account_ → registreren/inloggen, profiel bijwerken, bestellingen raadplegen.
4. _Support_ → FAQ bekijken/indienen, contactformulier sturen, nieuws lezen.

---

## Functionele eigenschappen

-   Publiek: Home, Shop, Nieuws, FAQ, Contact.
-   Zoeken & filteren van producten.
-   Winkelmand + Checkout (CRUD: toevoegen, bijwerken, verwijderen, bestellen).
-   Authenticatie: registreren, inloggen, wachtwoord reset.
-   Gebruikersdashboard: profiel bewerken + bestellingen.
-   Admin-dashboard:
-   CRUD voor gebruikers, producten (met foto's), bestellingen, nieuws, FAQ en contact-inbox.
-   E-mailnotificaties (contactformulier).
-   Beveiliging: CSRF, validatie, role-aware menu's.
-   Responsief ontwerp (moderne dark UI).

---

## Technische vereisten & implementatie

### Backend (Laravel)

-   Laravel 12 met PHP 8.2.
-   Migraties & seeders voor demo-data.
-   Middleware voor toegangscontrole.
-   Storage-link voor productafbeeldingen.

### Frontend

-   Blade templates + Tailwind/Vite.
-   Twee layouts: `resources/views/layouts/app.blade.php` (publiek/algemeen) en `resources/views/layouts/user.blade.php` (ingelogde gebruiker).
-   Herbruikbare Blade componenten in `resources/views/components/` (o.a. `input.blade.php`, `button.blade.php`, `card.blade.php`, `delete-button.blade.php`).
-   Validatie en foutmeldingen in formulieren.

### Database

-   SQLite (dev) of MySQL/PostgreSQL.
-   Tabellen: Users, Products, Orders, NewsItems, Faqs, FaqCategories, ContactMessages, Tags.

### Implementatie van elke technische vereiste (waar in de code?)

| Vereiste | Waar in de code |
|---|---|
| Minstens twee layouts | `resources/views/layouts/app.blade.php`, `resources/views/layouts/user.blade.php` |
| Component waar logisch | `resources/views/components/*.blade.php` (input, button, card, delete-button, ...) |
| Control structures in views | `resources/views/welcome.blade.php` regel 13 (`@forelse`), regel 17 (`@if`), regel 60 (`@foreach`) |
| CSRF protection | `@csrf` in alle formulieren, bv. `resources/views/admin/users/create.blade.php`, `resources/views/partials/header.blade.php` |
| XSS protection | Blade `{{ }}` auto-escaping in alle views (standaard Laravel-gedrag) |
| Client-side validation | `required`-attributen op formuliervelden, bv. `resources/views/auth/register.blade.php`, `resources/views/contact/form.blade.php` |
| Routes gebruiken enkel controller-methods | `routes/web.php` (alle routes wijzen naar een Controller-methode, o.a. `HomeController@index` voor de homepage en `Auth\EmailVerificationController` voor e-mailverificatie) |
| Routes gebruiken middleware | `routes/web.php` regel 67 (`guest`-groep), regel 80 (`auth`-groep), regel 91 (`auth` + `AdminMiddleware`-groep) |
| Routes gegroepeerd | `routes/web.php`: `Route::middleware(...)->group(...)` voor guest/auth/admin |
| Resource controllers voor CRUD | `app/Http/Controllers/Admin/UserManagementController.php`, `AdminProductController.php`, `AdminNewsController.php`, `AdminFaqCategoryController.php`, `AdminFaqController.php` (via `Route::resource`) |
| Eloquent models per entiteit | `app/Models/*.php` (User, Product, Order, NewsItem, Tag, Faq, FaqCategory, ContactMessage) |
| Relatie one-to-many | `app/Models/User.php` regel 39 (`hasMany(Order::class)`) + `app/Models/Order.php` regel 15 (`belongsTo(User::class)`); ook `FaqCategory.php` regel 12 (`hasMany(Faq::class)`) |
| Relatie many-to-many | `app/Models/NewsItem.php` regel 18 (`belongsToMany(Tag::class)`) + `app/Models/Tag.php` regel 12; ook `Order.php` regel 20 / `Product.php` regel 15 (`belongsToMany` met pivot-data) |
| Database + seeders | `database/migrations/*`, `database/seeders/*`, uitvoerbaar via `php artisan migrate:fresh --seed` |
| Authenticatie (login/logout, remember me, registreren, wachtwoord reset) | `app/Http/Controllers/Auth/LoginController.php`, `RegisteredUserController.php`, `PasswordResetLinkController.php`, `NewPasswordController.php` |
| Default admin account | `database/seeders/AdminUserSeeder.php` (username `admin`, e-mail `admin@ehb.be`, wachtwoord `Password!321`, `is_admin = true`) |

## Installatie

```plaintext
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### Database

```plaintext
mkdir -p database && touch database/database.sqlite
```

```plaintext
php artisan storage:link
php artisan migrate:fresh --seed #Seeders
```

### Start the project

```plaintext
npm run dev      # Vite -> In one cmd (laat dit draaien)
php artisan serve #In another cmd
```

> Als je de assets liever één keer bouwt in plaats van de dev-server te laten draaien: `npm run build` en start daarna enkel `php artisan serve`.

### Configuratie (.env)

```plaintext
APP_NAME="FashionHub Studio"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite
DB_DATABASE=<!PATHNAARHETPROJECT!>database/database.sqlite

MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_FROM_ADDRESS="noreply@ehb.be"
MAIL_FROM_NAME="${APP_NAME}"
MAIL_ADMIN=admin@ehb.be

QUEUE_CONNECTION=sync
```

---

## Screenshots

Screenshots van de website: nog toe te voegen bij de indiening.

## Gebruikte bronnen

Laravel Docs voor framework-functionaliteit.

Tailwind CSS Docs voor styling.

Vite Docs voor bundling.

ChatGPT AI-ondersteuning voor:

PHPUnit-tests in tests/Feature/ProfileTest.php (regels 1–20),

debuggen van bestel-logica in app/Http/Controllers/Admin/OrderController.php (regels 1–20),

validatie in app/Http/Controllers/UserController.php (regels 50–65),

database-seeders in database/seeders/ProductSeeder.php (regels 1–30),

inrichting van app/Http/Middleware/AdminMiddleware.php (regels 1–20).

Gebruikt om te debuggen in het algemeen

Foto's van internet voor de profielfoto's
