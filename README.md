# EL-zard — PT Jagat Digital Indonesia

**Company Website and Digital Product Catalog Built with Laravel**

EL-zard is a Laravel-based company website developed for **PT Jagat Digital Indonesia**. The project provides a platform to introduce the company, display digital products and services, present product details, and receive customer inquiries through a contact form.

The application is built with Laravel and PHP, with a database-backed contact message system.

---

## Project Overview

EL-zard is designed to serve as the company's digital presence and product information platform.

The application provides several main pages:

- Company homepage.
- Digital product catalog.
- Product detail page.
- Contact form for customer inquiries.
- Database storage for submitted contact messages.

The project was migrated from a static HTML website into a Laravel application to provide a more organized backend structure and database integration.

## Main Features

### 1. Company Homepage

The homepage serves as the main introduction to PT Jagat Digital Indonesia.

It provides visitors with information about the company and access to the available website sections.

Route:

```text
/
```

### 2. Digital Product Catalog

The product catalog displays the digital products and services offered by the company.

Route:

```text
/produk
```

### 3. Product Detail

Visitors can access individual product information through the product detail page.

Example:

```text
/produk-detail?id=company-profile
```

The `id` query parameter identifies the product whose details should be displayed.

### 4. Contact Form

The application provides a contact form for visitors who want to contact the company.

The form accepts:

| Field | Description |
|---|---|
| `name` | Customer name |
| `email` | Customer email address |
| `phone` | Optional phone number |
| `need` | Type of service or requirement |
| `message` | Customer inquiry |

Submitted messages are validated and stored in the `contact_messages` database table.

After successful submission, the visitor is redirected to the homepage with a success message.

---

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.3+ | Backend programming language |
| Laravel 13 | Web application framework |
| Composer 2 | PHP dependency management |
| SQLite | Default database |
| Eloquent ORM | Database interaction |
| Blade | Laravel templating system |
| HTML | Page structure |
| CSS | Website styling |
| JavaScript | Client-side interactions |

The project uses Laravel's standard application structure and Composer-based dependency management.

---

## System Requirements

Before installing EL-zard, make sure your environment meets these requirements:

| Requirement | Minimum |
|---|---|
| PHP | 8.3 or newer |
| Composer | Version 2 |
| Laravel | 13.x |
| PHP Extensions | Required Laravel extensions |
| Database | SQLite or MySQL |
| Web Browser | Modern browser |

Required PHP extensions include:

- Ctype
- cURL
- DOM
- Fileinfo
- Filter
- Hash
- Mbstring
- OpenSSL
- PCRE
- PDO
- Session
- Tokenizer
- XML
- SQLite support (`sqlite3` and `pdo_sqlite`) when using SQLite.

---

## Project Structure

The repository follows the Laravel application architecture.

```text
EL-zard/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ContactController.php
│   │
│   └── Models/
│       └── ContactMessage.php
│
├── bootstrap/
│
├── config/
│
├── database/
│
├── public/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── storage/
│
├── vendor/
│
├── .env
├── .env.example
├── artisan
├── composer.json
├── composer.lock
└── README.md
```

### Directory and File Explanation

#### `app/`

Contains the main application logic, including controllers and Eloquent models.

**`app/Http/Controllers/`**

Contains controllers responsible for handling incoming HTTP requests.

`ContactController.php` handles contact form submissions, validates the submitted data, and saves the message to the database.

**`app/Models/`**

Contains Eloquent models used to interact with database tables.

`ContactMessage.php` represents the contact message data model and defines the mass-assignable fields.

#### `bootstrap/`

Contains Laravel application bootstrapping files.

This directory is responsible for initializing the application and preparing its framework components.

#### `config/`

Contains application configuration files, including database, application, session, and other Laravel settings.

#### `database/`

Contains database-related resources such as migrations, factories, seeders, and the SQLite database file when SQLite is used.

#### `public/`

The public web root of the application.

Static assets such as CSS, JavaScript, images, and other publicly accessible files are served from this directory.

#### `resources/views/`

Contains Blade view templates used to render the website pages.

The main website views include the homepage, product catalog, and product detail page.

#### `routes/`

Contains route definitions for the application.

`routes/web.php` defines the website's HTTP endpoints and connects them to the corresponding views or controllers.

#### `storage/`

Contains generated application files, logs, cached files, and other runtime data managed by Laravel.

#### `vendor/`

Contains Composer-installed PHP dependencies, including the Laravel framework.

This directory is generated by Composer and should not be manually edited.

#### `artisan`

Laravel's command-line interface entry point.

Used to run migrations, start the development server, generate application keys, clear caches, and execute other framework commands.

#### `composer.json`

Defines project metadata, PHP requirements, Laravel dependencies, development dependencies, autoloading, and Composer scripts.

#### `composer.lock`

Locks the exact dependency versions installed for the project to help maintain consistent environments.

#### `.env.example`

Provides the example environment configuration used when setting up a new installation.

#### `.env`

Contains local environment variables, application keys, and database connection settings.

This file should not be committed with private credentials.

---

## Application Architecture

EL-zard follows Laravel's request and response lifecycle.

The general application flow is:

```mermaid
flowchart TD
    A["Visitor Opens Website"] --> B["Laravel Application"]
    B --> C["routes/web.php"]
    C --> D{"Requested Route"}
    D -->|"GET /"| E["home Blade View"]
    D -->|"GET /produk"| F["produk Blade View"]
    D -->|"GET /produk-detail"| G["produk-detail Blade View"]
    D -->|"POST /kontak"| H["ContactController"]
    H --> I["Request Validation"]
    I --> J["ContactMessage Model"]
    J --> K[("Database")]
    K --> L["Redirect with Success Message"]
    E --> M["HTML Response"]
    F --> M
    G --> M
    L --> M
```

### Request Lifecycle

1. A visitor accesses a URL through a web browser.
2. Laravel receives the HTTP request.
3. The routing system checks `routes/web.php`.
4. Laravel identifies the matching route.
5. The route either returns a Blade view or invokes a controller.
6. The application processes the request.
7. Laravel returns the appropriate response to the visitor.

### Contact Form Processing

The contact form follows a dedicated backend workflow:

1. The visitor fills out the contact form.
2. The browser sends a POST request to `/kontak`.
3. Laravel routes the request to `ContactController`.
4. The controller validates the submitted information.
5. The `ContactMessage` model stores the validated data.
6. Laravel redirects the visitor to the homepage.
7. A success message is displayed.

---

## Route Documentation

The application's web routes are defined in:

```text
routes/web.php
```

Current routes:

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/` | `home` | Company homepage |
| GET | `/produk` | `produk.index` | Product catalog |
| GET | `/produk-detail` | `produk.detail` | Product details |
| POST | `/kontak` | `contact.store` | Submit contact form |

### Route Implementation

```php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::view('/', 'home')->name('home');

Route::view('/produk', 'produk')->name('produk.index');

Route::view('/produk-detail', 'produk-detail')->name('produk.detail');

Route::post('/kontak', [ContactController::class, 'store'])
    ->name('contact.store');
```

---

## Contact Message System

The contact message functionality is implemented using Laravel controllers and Eloquent models.

### Controller

File:

```text
app/Http/Controllers/ContactController.php
```

The controller validates the incoming request:

```php
$validated = $request->validate([
    'name' => ['required', 'string', 'max:120'],
    'email' => ['required', 'email:rfc', 'max:160'],
    'phone' => ['nullable', 'string', 'max:30'],
    'need' => ['required', 'string', 'max:100'],
    'message' => ['required', 'string', 'max:5000'],
]);
```

After validation, the data is stored using:

```php
ContactMessage::create($validated);
```

### Model

File:

```text
app/Models/ContactMessage.php
```

The model defines the fields that can be mass-assigned:

```php
protected $fillable = [
    'name',
    'email',
    'phone',
    'need',
    'message'
];
```

### Database Table

The contact message system uses the following logical data structure:

| Column | Description |
|---|---|
| `id` | Unique record identifier |
| `name` | Customer name |
| `email` | Customer email |
| `phone` | Customer phone number |
| `need` | Customer requirement |
| `message` | Inquiry message |
| `created_at` | Record creation timestamp |
| `updated_at` | Record update timestamp |

The table is managed through Laravel database migrations.

---

## Installation Guide

This section explains how to install and run EL-zard on a local development environment.

### 1. Clone Repository

Open your terminal and execute:

```bash
git clone https://github.com/BIBzzDev/EL-zard.git
```

Move into the project directory:

```bash
cd EL-zard
```

### 2. Install Dependencies

Install the Laravel and PHP dependencies:

```bash
composer install
```

Composer will download the dependencies defined in `composer.lock`.

### 3. Create Environment File

Windows CMD:

```cmd
copy .env.example .env
```

PowerShell:

```powershell
Copy-Item .env.example .env
```

Linux or macOS:

```bash
cp .env.example .env
```

### 4. Create SQLite Database

The default configuration uses SQLite.

For Windows CMD:

```cmd
type nul > database\database.sqlite
```

For PowerShell:

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

For Linux or macOS:

```bash
touch database/database.sqlite
```

### 5. Generate Application Key

Run:

```bash
php artisan key:generate
```

Laravel will generate the application key and save it in `.env`.

### 6. Run Database Migrations

Execute:

```bash
php artisan migrate
```

This creates the database tables defined by the project's migrations.

### 7. Start Development Server

Run:

```bash
php artisan serve
```

The application will be available at:

```text
http://127.0.0.1:8000
```

Open the URL in your browser.

---

## Running with Windows and XAMPP

EL-zard can be developed using XAMPP on Windows.

### Installation Location

Place the project inside:

```text
C:\xampp\htdocs\EL-zard
```

Open CMD or PowerShell in the project directory.

Make sure PHP and Composer are accessible from your terminal.

Check PHP:

```bash
php -v
```

Check Composer:

```bash
composer -V
```

Then follow the installation steps:

```bash
composer install
```

```bash
copy .env.example .env
```

Create the SQLite database:

```bash
type nul > database\database.sqlite
```

Generate the application key:

```bash
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start the application:

```bash
php artisan serve
```

You can access the website at:

```text
http://127.0.0.1:8000
```

When using `php artisan serve`, you do not need to start Apache through the XAMPP Control Panel for this development server. MySQL is also not required when the application uses SQLite.

---

## Database Configuration

### Default SQLite Configuration

The default `.env.example` uses:

```env
DB_CONNECTION=sqlite
```

The database file is expected at:

```text
database/database.sqlite
```

Make sure the file exists before running migrations.

### Using MySQL Instead

If you prefer MySQL, create a database first using phpMyAdmin or the MySQL command line.

Then update your `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=el_zard
DB_USERNAME=root
DB_PASSWORD=
```

Use the credentials configured in your local MySQL installation.

After updating the database configuration, execute:

```bash
php artisan config:clear
php artisan migrate
```

---

## Useful Artisan Commands

Laravel provides several commands for application development and maintenance.

| Command | Purpose |
|---|---|
| `php artisan serve` | Start local development server |
| `php artisan migrate` | Run database migrations |
| `php artisan migrate:status` | Check migration status |
| `php artisan migrate:rollback` | Roll back the latest migration batch |
| `php artisan route:list` | Display registered routes |
| `php artisan config:clear` | Clear configuration cache |
| `php artisan cache:clear` | Clear application cache |
| `php artisan view:clear` | Clear compiled Blade views |
| `php artisan optimize:clear` | Clear Laravel optimization caches |
| `php artisan key:generate` | Generate application encryption key |

---

## Environment Configuration

The application environment is configured through `.env`.

Example configuration:

```env
APP_NAME="PT Jagat Digital Indonesia"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=id
APP_FAKER_LOCALE=id_ID

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=sqlite

SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

### Important Environment Notes

- `APP_NAME` defines the application name.
- `APP_ENV` defines the current environment.
- `APP_KEY` is used for application encryption.
- `APP_DEBUG` enables detailed error information during development.
- `APP_URL` defines the application's base URL.
- `DB_CONNECTION` determines which database driver is used.
- `SESSION_DRIVER` defines session storage.
- `CACHE_STORE` defines the cache storage mechanism.

For production deployment, use appropriate environment values, disable debug mode, and never expose sensitive environment credentials.

---

## Development Notes

Some values in the original website are examples and should be updated before production use.

### WhatsApp Contact Number

The WhatsApp number in the JavaScript source is currently an example:

```text
6280000000000
```

Replace it with the actual business WhatsApp number before publishing the website.

### Product Pricing

Product prices from the original source are example values.

Review and update all product prices before using the website commercially.

### External Resources

Some animations, fonts, or icons may depend on external resources.

An internet connection may be required for those resources to load correctly.

### Contact Form

The contact form stores submitted messages in the database. Ensure the database is configured and migrations have been executed before testing the form.

---

## Testing

The project includes PHPUnit as a development dependency.

Run the available test suite with:

```bash
php artisan test
```

Alternatively:

```bash
vendor/bin/phpunit
```

Use these commands to execute the project's automated tests.

---

## Security Considerations

Before deploying EL-zard to a production environment:

- Set `APP_ENV=production`.
- Set `APP_DEBUG=false`.
- Use a secure and private `APP_KEY`.
- Configure the correct production database credentials.
- Do not expose `.env` or other sensitive files.
- Keep Composer dependencies updated.
- Use HTTPS for the production website.
- Verify that contact form validation and CSRF protection remain enabled.
- Back up the database regularly.

Never upload real credentials, private keys, or production database passwords to a public repository.

---

## Future Development

Potential improvements for future versions include:

- Dedicated product management system.
- Dynamic product catalog backed by a database.
- Product administration dashboard.
- Contact message management dashboard.
- Email notifications for new inquiries.
- Improved product search and filtering.
- Better SEO and metadata management.
- Production deployment configuration.
- More comprehensive automated tests.

These are potential development directions and are not claims that the features are already implemented.

---

## Repository

GitHub:

https://github.com/BIBzzDev/EL-zard

Clone URL:

```bash
git clone https://github.com/BIBzzDev/EL-zard.git
```

---

## Author

**BIBzzDev**

GitHub: https://github.com/BIBzzDev

Project: PT Jagat Digital Indonesia

---

## License

The Composer project metadata declares the MIT license. Refer to the repository's actual license file and distribution terms when reusing or redistributing the project.
