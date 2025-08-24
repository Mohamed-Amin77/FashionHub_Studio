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
-   CRUD voor gebruikers, producten (met foto’s), bestellingen, nieuws, FAQ en contact-inbox.
-   E-mailnotificaties (contactformulier).
-   Beveiliging: CSRF, validatie, role-aware menu’s.
-   Responsief ontwerp (moderne dark UI).

---

## Technische vereisten & implementatie

### Backend (Laravel)

-   Laravel 10+ met PHP 8.2.
-   Migraties & seeders voor demo-data.
-   Policies & Middleware voor toegangscontrole.
-   Storage-link voor productafbeeldingen.

### Frontend

-   Blade templates + Tailwind/Vite.
-   Responsieve layout (`layouts.app`, `admin.layout`).
-   Validatie en foutmeldingen in formulieren.

### Database

-   SQLite (dev) of MySQL/PostgreSQL.
-   Tabellen: Users, Profiles, Products, Orders, News, FAQ, ContactMessages.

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
npm run dev      # Vite -> In one cmd
php artisan serve #In another cmd
```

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
