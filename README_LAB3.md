# Laboratory Work #3 (Laravel SPA + Advanced Architecture)

## Project Overview

This document describes the implementation of **Laboratory Work #3**, which upgrades the previous Laravel application into a fully functional Single Page Application (SPA) using Inertia.js and Vue 3. It also incorporates advanced architectural patterns in Laravel: Inversion of Control (IoC), Custom Middleware, background queues/jobs, and Events/Listeners.

Selected domain: **Variant 7 - Restaurant**  
Database engine: **SQLite**

---

## Implemented Features

### 1. Inertia.js + Vue.js SPA Interface
We implemented a responsive Vue 3 (Composition API) frontend integrated with Laravel using Inertia.js. The interface manages **Orders** and provides client-side routing via `<Link>` components:
- **Dashboard**: Displays key statistics like total orders, new orders, and total revenue (`/orders/dashboard`).
- **Index**: A paginated lists of all orders showing table number, employee name, dish, and status (`/orders`).
- **Form (Create/Edit)**: Uses Inertia's `useForm` hook to handle order submissions and validation error rendering (`/orders/create`).
- **Show**: Detail view of a single order showing all key attributes (`/orders/{id}`).

### 2. Dependency Inversion & IoC Container
To decouple database operations from controllers:
- Created the contract `App\Contracts\OrderServiceInterface` with three methods: `getPaginatedOrders()`, `createOrder()`, and `getOrderStats()`.
- Created concrete implementation `App\Services\OrderService`.
- Created mock class `App\Services\MockOrderService` which returns fixed data (illustrating simple swapability).
- Created service provider `App\Providers\OrderServiceProvider` and registered it in `bootstrap/providers.php` to bind `OrderServiceInterface` to `OrderService`.
- Injected the contract via constructor type-hinting in `OrderController`.

### 3. Middleware Request Filtering
- **Custom Business Middleware (`EnsureKitchenIsOpen`)**: Restricts creating orders to operational hours (e.g., between 8:00 AM and 11:00 PM). Returns a `403 Forbidden` error if triggered outside this window. Applied specifically to the store route.
- **Terminable Middleware (`LogRequestDuration`)**: Executes after the request is processed. It measures request execution duration (in milliseconds) and logs the URL and time to `storage/logs/laravel.log`. Applied to the `orders` route group.

### 4. Background Processing (Queues & Jobs)
- Configured queue driver to use `database`.
- Created `App\Jobs\ProcessOrderReport` implements `ShouldQueue`.
- The job accepts an `Order` model, sleeps for 2 seconds to simulate processing, logs the success status, and handles potential errors in its `failed()` method.

### 5. Events & Listeners (Pub/Sub)
- Event: `App\Events\OrderCreated` holds the `Order` model.
- **Sync Listener (`LogOrderCreation`)**: Fires immediately to log the order creation event.
- **Async Listener (`NotifyKitchen` implements `ShouldQueue`)**: Simulates sending a kitchen notification asynchronously in the background.

---

## Local Setup

### Requirements
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite

### Install and Run

```bash
# 1. Install dependencies
composer install
npm install

# 2. Configure Environment
cp .env.example .env
php artisan key:generate

# 3. Compile Assets
npm run build
```

### Starting Services

To run the application, start the servers in separate terminals:

```bash
# Start Laravel server (Serves at http://localhost:8000)
php artisan serve

# Start Vite server (for assets / Hot Module Replacement)
npm run dev

# Start Queue Listener (required to process async listeners and jobs)
php artisan queue:work
```

---

## Verification

1. Navigate to `http://localhost:8000/orders`.
2. If you are not authenticated, you will be redirected to the register page. Open `http://localhost:8000/register` to create an account.
3. Log in to access the Dashboard, view orders, and test the creation form.
4. Check `storage/logs/laravel.log` to verify that the request duration middleware, sync listener, async listener, and background jobs are executing and logging correctly.
