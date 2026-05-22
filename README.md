# ComicHub

## Projectbeschrijving

ComicHub is een dynamische webapplicatie gebouwd met Laravel 13. Het platform laat gebruikers toe om comics te ontdekken, te delen en te bespreken. Bezoekers kunnen comics bladeren, categorieën en tags verkennen, FAQ's raadplegen en contact opnemen met de beheerder. Ingelogde gebruikers kunnen comics posten, liken en becommentariëren. Admins beheren alle content via een apart adminpaneel.
<br>Het hele website werd gebouwd op een custom starter pack van onze leerkracht Backend Web. 
---

## Functionaliteiten

### Publiek (niet ingelogd)
- Comics bekijken en doorbladeren
- Categorieën en tags verkennen
- FAQ pagina raadplegen
- Gebruikersprofielen bekijken
- Contactformulier invullen

### Ingelogde gebruiker
- Account aanmaken en inloggen
- Eigen profiel bewerken (naam, bio, verjaardag, profielfoto)
- Comics posten
- Comics liken/unliken
- Commentaar plaatsen op comics
- FAQ vragen stellen

### Admin
- Volledig CRUD beheer van comics, categorieën, tags, FAQ's en gebruikers
- Gebruikers admin-rechten geven of afnemen
- Nieuwe gebruikers manueel aanmaken
- Email ontvangen bij contactformulier
- Email ontvangen bij nieuwe FAQ vraag dat via datzelfde email beantwoord kan worden

### Extra features
- Commentaarsysteem op comics
- Like/unlike systeem op comics
- Tag systeem met many-to-many relatie

---

## Technische vereisten — Implementatie

### Views

#### Minstens twee layouts
- **Publieke layout** : `resources/views/components/site-layout.blade.php`
- **Admin/gebruiker layout** : `resources/views/layouts/app.blade.php`
- **Guest layout** (login/register) : `resources/views/layouts/guest.blade.php`

#### Componenten
- Flash message : `resources/views/components/flash-message.blade.php`
- Navigatiebalk : `resources/views/components/site-layout-navigation.blade.php`
- Footer : `resources/views/components/site-layout-footer.blade.php`
- Knoppen : `resources/views/components/buttons/`
- Formuliervelden : `resources/views/components/form-fields/`
- Comic componenten : `resources/views/components/comics/`
- Gebruiker avatar : `resources/views/components/user/show-avatar-user.blade.php`

#### XSS bescherming
- Alle variabelen worden weergegeven via `{{ }}` (automatisch geëscaped door Blade)
- Voorbeeld : `resources/views/comics/index.blade.php`

#### CSRF bescherming
- `@csrf` aanwezig op alle formulieren
- Voorbeeld : `resources/views/comics/create.blade.php`

#### Client-side validatie
- HTML5 attributen (`required`, `maxlength`, `minlength`) op alle formulieren
- Voorbeeld : `resources/views/admin/comics/create.blade.php`

#### Control structures
- `@foreach`, `@if`, `@auth`, `@guest`, `@error`, `@forelse` gebruikt doorheen alle views
- Voorbeeld : `resources/views/comics/index.blade.php`

---

### Routes

#### Alle routes gebruiken controller methods
- Publieke routes : `routes/web.php`
- Auth routes : `routes/auth.php`

#### Middleware
- `auth` middleware op gebruikersroutes : `routes/web.php`
- `IsAdmin` middleware op adminroutes : `routes/web.php`

#### Gegroepeerde routes
```php
// Admin routes gegroepeerd met prefix, middleware en naam
Route::prefix('admin')->middleware(IsAdmin::class)->name('admin.')->group(function() {
    // routes/web.php
});
```

---

### Controllers

#### Resource controllers
- `App\Http\Controllers\Admin\ComicController` — CRUD comics (admin)
- `App\Http\Controllers\Admin\CategoryController` — CRUD categorieën
- `App\Http\Controllers\Admin\FaqController` — CRUD FAQ's
- `App\Http\Controllers\Admin\TagController` — CRUD tags
- `App\Http\Controllers\Admin\UserController` — CRUD gebruikers
- `App\Http\Controllers\ComicController` — publieke comics
- `App\Http\Controllers\FaqController` — publieke FAQ's
- `App\Http\Controllers\ContactController` — contactformulier

---

### Models & Relaties

#### Eloquent models
- `App\Models\User`
- `App\Models\Comic`
- `App\Models\Category`
- `App\Models\Tag`
- `App\Models\Faq`
- `App\Models\Comment`

#### One-to-many relaties
- `Category` → `Comic` : `app/Models/Category.php`
- `User` → `Comic` : `app/Models/User.php`
- `Comic` → `Comment` : `app/Models/Comic.php`
- `User` → `Comment` : `app/Models/User.php`

#### Many-to-many relaties
- `Comic` ↔ `Tag` (pivot tabel `comic_tag`) : `app/Models/Comic.php`
- `Comic` ↔ `User` likes (pivot tabel `comic_user_likes`) : `app/Models/Comic.php`

---

### Database

#### Migraties
- `database/migrations/`
- Uitvoeren via : `php artisan migrate:fresh --seed`

#### Seeders
- `database/seeders/DatabaseSeeder.php`
- Bevat : 10 gebruikers, 20 categorieën, 15 tags, 20 comics, 20 FAQ's

#### Default admin account
- **Username** : admin
- **Email** : admin@ehb.be
- **Password** : Password!321
- 
#### Default gebruiker account
- **Username** : test
- **Email** : test@test.com
- **Password** : test

---

### Authenticatie

- Login / Logout : `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Registratie : `app/Http/Controllers/Auth/RegisteredUserController.php`
- Wachtwoord vergeten : `app/Http/Controllers/Auth/PasswordResetLinkController.php`
- Wachtwoord resetten : `app/Http/Controllers/Auth/NewPasswordController.php`
- Remember me : aanwezig in loginformulier `resources/views/auth/login.blade.php`
- Admin middleware : `app/Http/Middleware/IsAdmin.php`

---

## Installatiehandleiding

### Vereisten
- PHP 8.4
- Composer
- Node.js & NPM

### Stappen
Dit zijn commandos om in eender welk terminal uit te voeren. Het kan vanuit de IDE zelf zijn, maar ook de gewone PowerShell
applicatie in windows. 
1. **Repository klonen**

Clone deze repository in een bestand.

Windows:
```bash
mkdir comichub
cd comichub
git clone https://github.com/LilianLevano/comichub
```


2. **Dependencies installeren**
```bash
composer install
npm install
```

3. **Environment configureren**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database instellen**
```bash
php artisan migrate:fresh --seed
```

5. **Storage linken**
<br>Indien de storage nog niet gelinkt is
```bash
php artisan storage:link
```


### Inloggen als admin
- **Email** : admin@ehb.be
- **Wachtwoord** : Password!321

---

## Screenshots

### Publieke pagina's

#### Homepage
![Homepage](docs/appscreenshots/homepage.png)

#### Comics (index and show)
![Comics](docs/appscreenshots/index-comics.png)
![Show Comic](docs/appscreenshots/show-comic.png)

#### Categories (index and show)
![Categories](docs/appscreenshots/index-categories.png)
![Show Category](docs/appscreenshots/show-category.png)

#### Tags (index and show)
![Tags](docs/appscreenshots/tags-index.png)
![Show Tag](docs/appscreenshots/show-tag.png)

#### FAQ (index and show)
![FAQ](docs/appscreenshots/faqs-index.png)
![Show FAQ](docs/appscreenshots/show-faq.png)

#### Contact
![Contact](docs/appscreenshots/contact-page.png)

#### Users (index and show)
![Users](docs/appscreenshots/users-index.png)
![Show User](docs/appscreenshots/show-user.png)

### User pagina's
Enige verschillen:

#### Comics (index and show)
Post button om een comic te posten en like button
![ComicsUser](docs/appscreenshots/index-user-comics.png)

Comment section om de post te commenteren
![ComicsShowUser](docs/appscreenshots/show-comic-user.png)

#### FAQ (index)
Ask button om een vraag op te stellen
![FAQUser](docs/appscreenshots/faq-user-index.png)

#### User setting
Sectie om profiel informatie aan te passen.
![UserSettings](docs/appscreenshots/user-info.png)

### Admin pagina's
#### Dashboard
![Dashboard](docs/appscreenshots/admin/dashboard.png)

#### Categories
![CategoriesAdmin](docs/appscreenshots/admin/categories/index.png)
![CategoriesCreate](docs/appscreenshots/admin/categories/create.png)
![CategoriesEdit](docs/appscreenshots/admin/categories/edit.png)

#### Comics
![ComicsAdmin](docs/appscreenshots/admin/comics/index.png)
![ComicsCreate](docs/appscreenshots/admin/comics/create.png)
![ComicsEdit](docs/appscreenshots/admin/comics/edit.png)

#### Users
![UsersAdmin](docs/appscreenshots/admin/users/index.png)
![UsersCreate](docs/appscreenshots/admin/users/create.png)
![UsersEdit](docs/appscreenshots/admin/users/edit.png)

#### FAQS
![FAQSAdmin](docs/appscreenshots/admin/FAQS/index.png)
![FAQSCreate](docs/appscreenshots/admin/FAQS/create.png)
![FAQSEdit](docs/appscreenshots/admin/FAQS/edit.png)

#### Tags
![TagsAdmin](docs/appscreenshots/admin/Tags/index.png)
![TagsCreate](docs/appscreenshots/admin/Tags/create.png)
![TagsEdit](docs/appscreenshots/admin/Tags/edit.png)

## Gebruikte bronnen

- [Laravel documentatie](https://laravel.com/docs)
- [Tailwind CSS documentatie](https://tailwindcss.com/docs)
- [Tom Select](https://tom-select.js.org/)
- [Alpine.js](https://alpinejs.dev/)
- AI chatlog (bijvoorbeeld) : *https://claude.ai/share/5b7a31a4-2b91-4cff-af8b-2e828e96a69e*
  - AI werd gebruikt om de stijl te maken van de hele website, fouten op te sporen in de code en heeft geholpen bij het realiseren van moeilijkere systemen zoals het like- en comment-systeem. 
