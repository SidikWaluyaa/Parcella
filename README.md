# PARCELLA - Enterprise Parcel Management System

## Setup Instructions

1.  **Database Setup**
    *   Ensure MySQL is running.
    *   Create a database named `parcella`.
    *   Check `.env` file credentials (default: root, no password).

2.  **Installation**
    ```bash
    composer install
    npm install
    npm run build
    ```

3.  **Database Migration & Seeding**
    ```bash
    php artisan migrate:fresh --seed
    ```
    This will create all tables and seed the following users:
    *   **Admin**: `admin@parcella.com` / `password`
    *   **Gudang**: `gudang@parcella.com` / `password`
    *   **Produksi**: `produksi@parcella.com` / `password`
    *   **Finance**: `finance@parcella.com` / `password`
    *   **Owner**: `owner@parcella.com` / `password`

4.  **Running the App**
    ```bash
    php artisan serve
    ```

## Architecture

*   **Service Layer**: Business logic in `app/Services`.
*   **Enums**: Status and Types in `app/Enums`.
*   **Role-Based Access**: Middleware `role:admin`, `role:gudang`, etc.
*   **Events**: Stock and Production events (in progress).

## Usage

*   **Gudang**: Manage items, purchasing (stock in), and approve stock requests.
*   **Produksi**: Create parcels, orders, and assign PICs.
*   **Finance**: View P&L, production costs are auto-calculated.
*   **Owner**: View-only dashboard.
