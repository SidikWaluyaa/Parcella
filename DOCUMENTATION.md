# PARCELLA System Documentation

## 1. Introduction
PARCELLA is an Enterprise Parcel Management System built on Laravel 11. It facilitates the end-to-end workflow of parcel production - from raw material inventory to final assembly and financial reporting.

## 2. System Architecture
The application follows a modular, **Service-Oriented Architecture** within Laravel:

*   **Controllers**: Handle HTTP requests and inputs.
*   **Services**: Encapsulate business logic (`InventoryService`, `ProductionService`, `FinanceService`).
*   **Events/Listeners**: Handle side-effects like logging (`ProductionStatusUpdated` -> `LogProductionActivity`).
*   **Repo/Models**: Direct database interaction.

### Tech Stack
*   **Framework**: Laravel 11
*   **Frontend**: Blade + TailwindCSS (Red Theme) + Alpine.js
*   **Database**: MySQL
*   **Authentication**: Laravel Breeze (Customized)

## 3. User Roles & Access

| Role | Email (Default) | Access Scope |
| :--- | :--- | :--- |
| **Admin** | `admin@parcella.com` | Full, Unrestricted Access |
| **Gudang** | `gudang@parcella.com` | Inventory Management, Stock In/Out, Stock Alerts |
| **Produksi**| `produksi@parcella.com`| Parcel Creation, Order Management, Workflow |
| **Finance** | `finance@parcella.com` | Transaction Recording, P&L Reports |
| **Owner** | `owner@parcella.com` | Read-only Dashboard & Insights |
*(Default Password: `password`)*

## 4. Workflows

### A. Inventory Management (Gudang)
1.  **Add Items**: Go to *Master Barang* -> *Create*. Define name, unit, and purchase price.
2.  **Purchase Stock**: Go to *Stok Masuk* -> *Create*. Select Item and Qty. Buying Price auto-updates the Master Item price.
3.  **Low Stock**: Items below `minimum_stock` appear on the Dashboard with alerts.

### B. Production Workflow (Produksi)
1.  **Define Parcel**: Go to *Master Parcel*. Add a new Parcel. Use the **BOM Form** to define which Items (and Qty) are needed for 1 Parcel.
2.  **Create Order**: Go to *Orders* -> *Create*. Select Parcel and Qty. Status: `DRAFT`.
3.  **Assign PIC**: Open Order -> Click *Assign PIC*. Select staff. Status: `ASSIGNED`.
4.  **Request Stock**: Info Warehouse to prepare items. Click *Request Stock*. Status: `WAITING_STOCK`.
5.  **Start Production**: Warehouse approves (simulated by clicking Start). System **automatically deducts stock** based on BOM x Qty. Status: `IN_PROGRESS`.
6.  **Finish**: Click *Finish Production*. System calculates cost and logs it to Finance. Status: `COMPLETED`.

### C. Financials (Finance)
1.  **Transactions**: Record generic Income or Expenses manually.
2.  **Production Costs**: PROD expenses are auto-recorded when production finishes.
3.  **Reports**: View Profit & Loss Statement filtered by date. Net Profit = Total Income - Total Expenses.

### D. Owner Overview
*   View Real-time Stock Value.
*   Monitor active Production Orders.
*   Analyze Monthly P&L charts.

## 5. Deployment Guide
1.  **Requirements**: PHP 8.2+, MySQL, Composer, NodeJS.
2.  **Setup**:
    ```bash
    composer install
    npm install && npm run build
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    ```
3.  **Queues**: For event/listeners, ensure the queue worker is running:
    ```bash
    php artisan queue:work
    ```
