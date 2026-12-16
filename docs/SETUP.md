# Local setup and after-pull checklist

Use PHP 8.3 or newer with SQLite support, Composer, Git, Node.js 22.12+ and npm.
These commands are for PowerShell. Use a fresh checkout for this branch so that your other database stays separate.

## First time

```powershell
git clone --branch feature/homely-frontend-0e4b80c https://github.com/ahmedtahoun04/home-services-platform homely-demo
cd homely-demo
composer install
npm ci
npm run build
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Open http://127.0.0.1:8000

## After every `git pull`

```powershell
composer install
npm ci
npm run build
php artisan migrate
php artisan optimize:clear
php artisan test
```

Run the demo seeders only on a fresh local database. Running them again resets the sample accounts and catalog. The new migration keeps old records, and older bookings display the current listing price if no original price was recorded.

Customer and admin login use Laravel sessions. The site uses Istanbul time and USD pricing. Customers can cancel a pending or approved visit at least 24 hours in advance. Open a booking record to print it or save a PDF through the browser. Messages for sample listings go to the admin inbox. Once an application is approved, messages for that listing go to its provider. Open conversations refresh every ten seconds.

The database file (`database/database.sqlite`) is NOT shared through Git, so each
developer must run `php artisan migrate` after pulling schema changes. Rebuild the assets when the frontend changes.

To see the real error: `Get-Content storage\logs\laravel.log -Tail 30`

## Demo accounts (from the seeder)

| Role | Email | Password |
|---|---|---|
| Admin | admin@homely.test | Admin12345 |
| Customer | customer@homely.test | Customer12345 |
