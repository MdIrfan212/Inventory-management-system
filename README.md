# Inventory Management System (Laravel)

A Laravel 13 + Blade version of the Express/React app in `../backend` and `../frontend`.

## Run

Needs the PostgreSQL 16 service (`postgresql-x64-16`) running, with database `inventory_laravel`.

```powershell
cd laravel
.\run.ps1    # http://localhost:8000
```

`run.ps1` uses the official PHP 8.5 from winget, because Herd Lite's `php` (first on PATH) has no PostgreSQL driver. For other artisan commands use the same PHP, e.g. to reset the data:

```powershell
& "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\PHP.PHP.NTS.8.5_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe" artisan migrate:fresh --seed
```

## Test accounts

| Username | Location |
|---|---|
| `admin` | Administration Office |
| `store_user` | Central Warehouse Store |
| `pharmacy_user` | Main Hospital Pharmacy |
| `lab_user` | Clinical Laboratory |
| `ward_user` | General Ward |

All of them use the password in `DEFAULT_ADMIN_PASSWORD` in `.env`.

## Database

PostgreSQL, database `inventory_laravel` (settings in `.env`). The Express app uses `inventory_db` on the same server.

## Where things are

| Original (Express/React) | Laravel |
|---|---|
| `prisma/schema.prisma` | `database/migrations/`, `app/Models/` |
| `prisma/seed.ts` | `database/seeders/DatabaseSeeder.php` |
| JWT `authenticate` middleware | session login, `AuthController` |
| `requireAdmin` / operational check | `app/Http/Middleware/Ensure*.php` (`admin`, `operational`) |
| products / locations / users modules | `app/Http/Controllers/Admin/*Controller.php` |
| inventory module | `Admin/StockController.php` (allocate, ledger), `InventoryController.php` (distribute, trash) |
| React pages | `resources/views/` |
