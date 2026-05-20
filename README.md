# Laboratory Work #2 (Laravel + Databases)

## Project Overview

This repository contains the implementation of **Laboratory Work #2** for the topic:

- Raw SQL in Laravel (`DB` facade)
- Query Builder
- Eloquent ORM
- Eloquent Relationships

Selected domain: **Variant 7 - Restaurant**  
Database engine: **SQLite**

The implementation focuses on code and API demonstration endpoints (JSON responses).

## Database Schema (Restaurant)

The domain includes 5 main tables:

1. `categories`
2. `dishes`
3. `employees`
4. `tables`
5. `orders`

Main relationships:

- `Category` has many `Dish`
- `Employee` has many `Order`
- `DiningTable` has many `Order`
- `Dish` has many `Order`
- `Order` belongs to `Employee`, `DiningTable`, and `Dish`
- One-to-one demo: `DiningTable` belongs to `Employee` as `responsible_employee_id`

## Implemented Parts

### 1) Raw SQL Demo

Route:

- `GET /raw-demo`

Demonstrates:

- `DB::statement` and `DB::unprepared`
- `DB::select` with positional and named parameters
- `DB::insert`, `DB::update`, `DB::delete`
- `DB::transaction` for related operations

### 2) Query Builder Demo

Routes:

- `GET /qb/all`
- `GET /qb/filter`
- `GET /qb/selected-columns`
- `GET /qb/paginated`
- `GET /qb/aggregates`
- `GET /qb/join-inner`
- `GET /qb/join-left`
- `GET /qb/join-right`
- `GET /qb/insert-update-delete`

Includes filtering, projections, pagination, aggregates, joins, and write operations.
For SQLite, `/qb/join-right` contains a documented fallback equivalent.

### 3) Eloquent CRUD Demo

Routes:

- `GET /eq/index`
- `GET /eq/show/{id}`
- `GET|POST /eq/store`
- `GET|PUT|PATCH /eq/update/{id}`
- `GET|DELETE /eq/destroy/{id}`
- `GET /eq/stats`
- `GET /eq/big-data`

Includes:

- read operations (`all`, `where`, `findOrFail`, `firstWhere`)
- create (`new + save`, `create`)
- update (single and mass)
- delete (`delete`, `destroy`)
- aggregate methods (`count`, `max`, `avg`)
- memory comparison for `chunk`, `cursor`, `lazy`

### 4) Eloquent Relationships Demo

Routes:

- `GET /rel/related-model`
- `GET /rel/related-collection`
- `GET /rel/eager-loading`
- `GET /rel/filter-through-relations`
- `GET /rel/aggregates`
- `GET|POST /rel/create-related`

Demonstrates:

- model-to-model access
- related collections
- eager loading
- `has` / `whereHas`
- `withCount`
- creating related records via relationship methods

## Project Structure (Key Files)

- `routes/web.php`
- `app/Http/Controllers/QueryBuilderController.php`
- `app/Http/Controllers/EloquentController.php`
- `app/Http/Controllers/RelationshipController.php`
- `app/Models/Category.php`
- `app/Models/Dish.php`
- `app/Models/Employee.php`
- `app/Models/DiningTable.php`
- `app/Models/Order.php`
- `database/migrations/*restaurant tables*`
- `database/factories/*`
- `database/seeders/DatabaseSeeder.php`

## Local Setup

### Requirements

- PHP 8.3+
- Composer
- SQLite extension enabled in PHP

### Install and Run

```bash
composer install
cp .env.example .env
php artisan key:generate
```

For SQLite, ensure:

- `DB_CONNECTION=sqlite`
- `DB_DATABASE=database/database.sqlite`

Create the DB file if needed:

```bash
type nul > database/database.sqlite
```

Run migrations and seed data:

```bash
php artisan migrate:fresh --seed
```

Start the app:

```bash
php artisan serve
```

## Quick Verification

Open these URLs in browser/Postman:

- `http://127.0.0.1:8000/raw-demo`
- `http://127.0.0.1:8000/qb/all`
- `http://127.0.0.1:8000/eq/index`
- `http://127.0.0.1:8000/rel/eager-loading`

All demo routes return JSON.