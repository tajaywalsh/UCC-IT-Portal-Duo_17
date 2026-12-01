# IT Department Portal Phase 2

The IT Department Portal is a Laravel and Livewire web application for presenting departmental courses and staff, accepting public contact messages, and managing portal content.

## Team members

| Name | Student ID |
|---|---|
| `[Tajay Walsh]` | `[20245420]` |
| `[Leah Wilson]` | `[20235287]` |
## Features

- Public course directory with course details
- Public staff directory with individual staff profiles
- Admissions, contact, and social media pages
- Contact Head of Department message submissions
- Administrator dashboard and statistics
- Course, staff, and message management
- User authentication, email verification, profile settings, passkeys, and two-factor authentication
- PWA support and offline service worker behavior

## Technology Stack

- PHP 8.3+
- Laravel 13
- Livewire 4
- Laravel Fortify
- Blade templates
- Tailwind CSS 4
- Vite Plus
- SQLite by default
- PHPUnit

## Requirements

- XAMPP or another PHP development environment
- PHP 8.3 or newer
- Composer
- Node.js and npm
- SQLite support enabled for PHP

## Installation

1. Clone the project or place it in your XAMPP web directory:

   ```text
   C:\xampp\htdocs\itportal-laravel
   ```

2. Install PHP dependencies:

   ```powershell
   composer install
   ```

3. Create the environment file:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Generate the application key:

   ```powershell
   php artisan key:generate
   ```

5. Create the SQLite database file if it does not already exist:

   ```powershell
   New-Item database\database.sqlite -ItemType File
   ```

6. Run migrations and seeders:

   ```powershell
   php artisan migrate --seed
   ```

7. Install front-end dependencies and build assets:

   ```powershell
   npm install
   npm run build
   ```

## Running the Application

Start the Laravel development server:

```powershell
php artisan serve
```

The application is available at `http://127.0.0.1:8000`.

For front-end development with asset watching:

```powershell
npm run dev
```

## Default Administrator Account

The database seeder creates an administrator account:

- Email: `tajaywalsh00@gmail.com`
- Password: `Admin@12345`

Change this password immediately after local setup or use a different credential in production.

## Administrator Area

The administrator area requires authentication and the administrator role.

- Dashboard: `/dashboard`
- Course management: `/admin/courses`
- Staff management: `/admin/staff`
- Received messages: `/admin/messages`

## Public Pages

- Home: `/`
- Courses: `/courses`
- Staff: `/staff`
- Contact: `/contact`
- Admissions: `/admissions`
- Social media: `/social-media`

## Testing

Run the Laravel test suite:

```powershell
php artisan test
```

Run code formatting checks:

```powershell
composer lint:check
```

Run static analysis:

```powershell
composer types:check
```

## Project Structure

- `app/` - Controllers, models, middleware, requests, actions, and Livewire classes
- `bootstrap/` - Application bootstrap and provider configuration
- `config/` - Laravel configuration files
- `database/` - Migrations, seeders, and factories
- `resources/views/` - Blade and Livewire view templates
- `resources/css/` - Application Tailwind CSS
- `resources/js/` - Front-end JavaScript
- `routes/` - Web, API, console, and settings routes
- `public/` - Public assets and the service worker
- `tests/` - PHPUnit feature and unit tests

## Development Notes

- The `.env` file is local configuration and should not be committed.
- The default database configuration uses SQLite.
- Run `php artisan migrate:fresh --seed` when you need to reset the development database and restore sample data.
- The service worker caches offline content through `public/sw.js`.

# Contribution table

Replace the placeholders with each partner's actual contributions. Both partners must contribute to PHP application features and database features.

| Team member | PHP application contribution | Database contribution |
|---|---|---|
| `Tajay Walsh` | `Filled each webpage and organized it for design` | `Created the SQL database and connected it to the PHP/Laravel` |
| `Leah Wilson` | `Formatted the navigation within the PHP and created the CSS (layout, designs, animations)` | |

## AI Use Statement

AI assistance was used to review the assignment requirements, explain PHP concepts, and help with formatting the the files and folder, it also help us in detecting syntat errors, as well as minor css padding and margin fixes.
AI tools was use to generate ideas, explain Laravel and PWA concepts, debug the PHP, Blade, JavaScript and configuration our project.
 
### Prompt log

- Asked for a comparison of the project against the assignment requirements.
- Asked for help implementing Laravel configuration and explaining the the controllers needed.
- Asked for help with the controllers code and help understanding the relevant files needed there use.
- Asked for comments to explain the project code.
- Use google AI mode for the course description.
- Asked for an explanation for wrong when the page loaded errors.

## Certification

- Duo_17 Sign statement

> We certify that this submission is our own work, except where assistance or sources are acknowledged, and that both partners contributed to the project as described above.

| Team member | Signature | Date |
|---|---|---|
| `Tajay Walsh` | `T.Walsh` | `01/12/2026` |
| `Leah Wilson` | `L.Wilson` | `01/12/2026` |
