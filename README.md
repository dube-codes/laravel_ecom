# Laravel E-commerce Learning Project

## Project overview

I built this as a personal learning project with a Laravel storefront and an admin area for managing the catalog. The site uses server-rendered Blade pages.

Repository: [dube-codes/laravel_ecom](https://github.com/dube-codes/laravel_ecom)

## Features

- A storefront homepage with category and active-product sections.
- Admin pages for the dashboard, products, categories, brands, and product images.
- Login, registration, password reset, and email-verification routes provided by the Laravel application.
- Product and catalog image uploads.
- Role-based access to the admin routes.

The cart control is presentational; cart and checkout behavior are not implemented.

## Screenshots

### Storefront

![Storefront homepage with navigation, hero, and shopping highlights](docs/screenshots/storefront.png)

### Admin dashboard

![Admin dashboard with catalog counts and quick actions](docs/screenshots/admin-dashboard.png)

### Product management

![Admin product catalog with prices, status, and management actions](docs/screenshots/admin-products.png)

## Tech stack

- PHP `^8.2` and Laravel `^12.0` (from `composer.json`).
- MySQL on XAMPP for my local database; `.env.example` currently defaults to SQLite.
- Composer for PHP dependencies.
- Node.js/npm and Vite for frontend assets.
- Blade, Bootstrap, Font Awesome, and project CSS/JavaScript.

The project does not pin a Node.js version in `package.json`.

## Project structure

```text
app/Http/Controllers/       Web, authentication, and admin controllers
app/Http/Middleware/        Admin-access middleware
app/Http/Requests/          Form request validation
app/Models/                 Eloquent models and relationships
bootstrap/                  Laravel application bootstrap
config/                     Framework configuration
database/migrations/        Database schema migrations
database/factories/         Model factories
database/seeders/           Database seeders
public/assets/              Frontend and admin assets
public/uploads/             Publicly served uploaded files
resources/views/            Blade layouts and pages
routes/                     Web, authentication, and admin routes
tests/                      Automated tests
```

## Database setup and migrations

My local setup uses MySQL from XAMPP. Start MySQL in the XAMPP Control Panel and create a database in phpMyAdmin. For example:

```sql
CREATE DATABASE laravel_ecom CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Set the connection values in `.env` to match that database and your local MySQL credentials, then run the migrations:

```powershell
php artisan migrate
```

The committed `.env.example` still sets `DB_CONNECTION=sqlite`; change the local `.env` to `mysql` to use XAMPP. The database schema is defined in `database/migrations`. A `users` table supports authentication and roles; catalog tables cover products, categories, brands, and product images. The project also has migrations for Laravel sessions and other framework tables.

`php artisan db:seed` runs the configured `DatabaseSeeder`. The user factory contains a fixed development/test password; do not use factory-created accounts in production.

## Installation and setup

These are Windows PowerShell instructions for cloning this repository.

```powershell
git clone https://github.com/dube-codes/laravel_ecom.git
cd laravel_ecom
composer install
if (-not (Test-Path .env)) {
    Copy-Item .env.example .env
}
php artisan key:generate
```

Start MySQL in the XAMPP Control Panel, create a database (for example, `laravel_ecom`) in phpMyAdmin, and configure the local `.env` with the MySQL settings shown below. Then run the migrations:

```powershell
php artisan migrate
```

Install the frontend dependencies:

```powershell
npm ci
```

There is no Python environment or Python dependency manifest in this project. The setup uses Composer and npm instead.

## Environment variables

`.env.example` is the project template. Keep actual credentials in the local `.env` file and do not commit them. These are the relevant variable names; values below are placeholders, not real secrets:

```dotenv
APP_NAME=<application-name>
APP_ENV=<environment>
APP_KEY=<generated-application-key>
APP_DEBUG=<true-or-false>
APP_URL=<application-url>

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_ecom
DB_USERNAME=<xampp-mysql-username>
DB_PASSWORD=<xampp-mysql-password>

SESSION_DRIVER=<session-driver>
SESSION_LIFETIME=<minutes>
SESSION_EXPIRE_ON_CLOSE=<true-or-false>
CACHE_STORE=<cache-store>
QUEUE_CONNECTION=<queue-driver>

MAIL_MAILER=<mailer>
MAIL_HOST=<mail-host-if-needed>
MAIL_PORT=<mail-port-if-needed>
MAIL_USERNAME=<mail-username-if-needed>
MAIL_PASSWORD=<mail-password-if-needed>
MAIL_FROM_ADDRESS=<sender-address>
MAIL_FROM_NAME=<sender-name>

VITE_APP_NAME=<application-name>
```

The committed `.env.example` uses SQLite and database-backed sessions/cache/queue. My local database uses XAMPP MySQL; the database name above is an example and can be changed to match the database you create. The sample environment uses the `log` mailer, so outgoing mail is written to the application log rather than delivered by an external mail service.

## How to run

Make sure MySQL is running in XAMPP, then start the Laravel development server:

```powershell
php artisan serve
```

In another terminal, start Vite while developing frontend assets:

```powershell
npm run dev
```

To build frontend assets for deployment:

```powershell
npm run build
```

The app is available at the URL printed by `php artisan serve`. To run the test suite:

```powershell
php artisan test
```

Confirm the setup by opening the application homepage and checking that it renders.

## Web routes

There is no dedicated `routes/api.php` or JSON API contract. The routes below are web pages and form actions. Successful page requests normally return HTML with status 200; successful form actions normally redirect with status 302. Validation failures also return through Laravel's web validation flow. This project does not define REST-style 201 create responses.

### Public and account routes

| Method | Path                               | Description                                                           | Auth / typical response |
| ------ | ---------------------------------- | --------------------------------------------------------------------- | ----------------------- |
| GET    | `/`                                | Storefront homepage; admins are redirected to the admin dashboard.    | Public; 200 or 302      |
| GET    | `/dashboard`                       | Authenticated, verified user's dashboard.                             | Auth + verified; 200    |
| GET    | `/register`                        | Registration form.                                                    | Guest; 200              |
| POST   | `/register`                        | Create and sign in a user.                                            | Guest; 302              |
| GET    | `/login`                           | Login form.                                                           | Guest; 200              |
| POST   | `/login`                           | Authenticate; admins go to `/admin/dashboard`, other users go to `/`. | Guest; 302              |
| POST   | `/logout`                          | End the authenticated session.                                        | Auth; 302               |
| GET    | `/forgot-password`                 | Password-reset request form.                                          | Guest; 200              |
| POST   | `/forgot-password`                 | Send a password-reset link.                                           | Guest; 302              |
| GET    | `/reset-password/{token}`          | Password-reset form.                                                  | Guest; 200              |
| POST   | `/reset-password`                  | Reset a password using the submitted token.                           | Guest; 302              |
| GET    | `/verify-email`                    | Email-verification notice.                                            | Auth; 200               |
| GET    | `/verify-email/{id}/{hash}`        | Verify an email address; signed and rate-limited.                     | Auth; redirects         |
| POST   | `/email/verification-notification` | Send another verification notification; rate-limited.                 | Auth; 302               |
| GET    | `/confirm-password`                | Password-confirmation form.                                           | Auth; 200               |
| POST   | `/confirm-password`                | Confirm the current password.                                         | Auth; 302               |
| PUT    | `/password`                        | Update the authenticated user's password.                             | Auth; 302               |
| GET    | `/profile`                         | Edit the authenticated user's profile.                                | Auth; 200               |
| PATCH  | `/profile`                         | Update the authenticated user's profile.                              | Auth; 302               |
| DELETE | `/profile`                         | Delete the authenticated user's account.                              | Auth; 302               |

### Admin routes

Every `/admin` route requires authentication and the `isAdmin` middleware. The middleware rejects authenticated users whose role is not `admin`.

| Method       | Path                                            | Description                                                                | Typical response                            |
| ------------ | ----------------------------------------------- | -------------------------------------------------------------------------- | ------------------------------------------- |
| GET          | `/admin/dashboard`                              | Admin dashboard.                                                           | 200                                         |
| GET          | `/admin/brands`                                 | List brands.                                                               | 200                                         |
| POST         | `/admin/brands`                                 | Create a brand.                                                            | 302                                         |
| GET          | `/admin/brands/create`                          | Brand creation form.                                                       | 200                                         |
| GET          | `/admin/brands/{brand}`                         | Show a brand.                                                              | 200                                         |
| GET          | `/admin/brands/{brand}/edit`                    | Edit a brand.                                                              | 200                                         |
| PUT or PATCH | `/admin/brands/{brand}`                         | Update a brand.                                                            | 302                                         |
| DELETE       | `/admin/brands/{brand}`                         | Delete a brand.                                                            | 302                                         |
| GET          | `/admin/brands/{id}/delete`                     | Custom brand deletion action.                                              | 302                                         |
| GET          | `/admin/categories`                             | List categories.                                                           | 200                                         |
| POST         | `/admin/categories`                             | Create a category.                                                         | 302                                         |
| GET          | `/admin/categories/create`                      | Category creation form.                                                    | 200                                         |
| GET          | `/admin/categories/{category}`                  | Show a category.                                                           | 200                                         |
| GET          | `/admin/categories/{category}/edit`             | Edit a category.                                                           | 200                                         |
| PUT or PATCH | `/admin/categories/{category}`                  | Update a category.                                                         | 302                                         |
| DELETE       | `/admin/categories/{category}`                  | Delete a category.                                                         | 302                                         |
| GET          | `/admin/categories/{id}/delete`                 | Custom category deletion action.                                           | 302                                         |
| GET          | `/admin/products`                               | List products.                                                             | 200                                         |
| POST         | `/admin/products`                               | Create a product.                                                          | 302 when successful; see limitations below. |
| GET          | `/admin/products/create`                        | Product creation form.                                                     | 200                                         |
| GET          | `/admin/products/{product}`                     | Show a product. The route exists, but its controller action is unfinished. | Not implemented                             |
| GET          | `/admin/products/{product}/edit`                | Edit a product.                                                            | 200                                         |
| PUT or PATCH | `/admin/products/{product}`                     | Update a product.                                                          | 302                                         |
| DELETE       | `/admin/products/{product}`                     | Delete a product.                                                          | 302                                         |
| GET          | `/admin/products/{id}/delete`                   | Custom product deletion action.                                            | 302                                         |
| GET          | `/admin/products/{id}/images`                   | List a product's images.                                                   | 200                                         |
| GET          | `/admin/products/{id}/images/create`            | Product image upload form.                                                 | 200                                         |
| POST         | `/admin/products/{id}/images`                   | Upload product images.                                                     | 302                                         |
| GET          | `/admin/products/{id}/images/{image_id}/delete` | Custom product image deletion action.                                      | 302                                         |

The custom `GET .../delete` routes perform deletion. The admin resource `DELETE` routes are also registered.

Laravel also provides framework-managed routes such as `/up`; they are not application API endpoints.

## What I learned

This project practices Laravel routing, middleware, authentication, form requests, validation, Eloquent models and relationships, migrations, Blade templates, file uploads, and Vite-based asset development.

## Known limitations

- Product creation has a bug in `CreateProductFormRequest::prepareForValidation()`: it references an undefined `$category` while preparing the UUID.
- Product `quantity` is stored as a string in the database but validated as an integer.
- Product `category_id` and `brand_id` validation checks integer values but not whether the related records exist. The product migration does not add foreign-key constraints.
- The product resource has a show route, but the controller's `show()` method and a product detail view are unfinished.
- Several custom deletion actions use `GET`, which is not an appropriate HTTP method for destructive actions.
- Product, category, and brand image deletion checks a filename without resolving the corresponding `public/uploads/...` path, so the file may remain. Product-image deletion has a separate path-aware implementation.
- Product image upload filename construction omits the dot before the extension.
- The cart display is static; no cart or checkout backend was found.
- New registrations default to the regular user role. No admin-user provisioning workflow was found.
- The user factory uses a fixed development/test password. Do not use factory-created accounts in production.
- The sample mailer writes messages to logs. External email delivery is not configured in the sample environment.
- Admin listing queries do not paginate their results.
- The route paths do not define API version segments or explicit numeric constraints for all ID parameters.
- No unauthenticated route returning user profile data was found. Admin routes require authentication and admin authorization.
- There are no JSON schemas or OpenAPI/Swagger documentation in the project.

## Potential improvements

- Fix product creation and add tests for its validation and UUID generation.
- Add foreign-key constraints and existence validation for related catalog records; align the database type and validation rule for `quantity`.
- Finish the product detail action and view.
- Replace destructive GET actions with CSRF-protected DELETE forms.
- Store uploads through Laravel's filesystem APIs, use correctly formed filenames, and consistently remove files when records are deleted.
- Add an admin account provisioning process and paginate catalog listings.
- Implement server-side cart and checkout behavior if the project scope expands to include purchasing.
- Add tests for authorization, catalog CRUD, and upload/deletion flows.
