# Warehouse & Inventory API (Laravel 12)

This project implements a **warehouse & inventory management API** using **Laravel 12 + Sanctum authentication**.

## Features
- Manage **Warehouses**, **InventoryItems**, **Stocks**, and **StockTransfers**.
- **Auth-protected** stock creation and transfer (via Sanctum tokens).
- **Search & filter** inventory items by name and price.
- **Pagination** for large result sets.
- **Caching** for fetching warehouse inventory to optimize performance.
- **Events & Listeners**: `LowStockDeducted` triggers email to admin.
- **Unit test** for stock update logic.
- **Feature test** for successful transfer.
- **Event test** to assert low-stock email dispatch.

---

## ⚙️ Installation
1. Clone repository:
   ```bash
   git clone https://github.com/ahmedsafroot/iZamTask
   ```
2. Install dependencies:
   ```bash
   composer install
   ```
3. Copy env file:
   ```bash
   cp .env.example .env
   ```
   Configure DB, MAIL, CACHE.

   Add also these vars for default seeder user:
   ```env
   ADMIN_EMAIL=admin@example.com
   LOW_STOCK_THRESHOLD=5
   PER_PAGE=10
   USER_NAME=User
   USER_EMAIL=test@example.com
   USER_PASSWORD=password123
   ```
4. Generate app key:
   ```bash
   php artisan key:generate
   ```
5. Run migrations:
   ```bash
   php artisan migrate
   ```
6. Install Sanctum:
   ```bash
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   php artisan migrate
   ```

---

## 🔑 Authentication
- Register/Login to get a Sanctum token.
- Use the token in **Authorization header**:
  ```http
  Authorization: Bearer {token}
  ```

---

## 📌 API Endpoints

### Auth
- `POST /api/login` → Login, get token.
- `POST /api/logout` → Logout.

### Inventory Items
- `GET /api/inventory` → List inventory items (paginated).
- `GET /api/inventory-items/search?name=...&price_min=...&price_max=...` → Search.

### Stocks
- `POST /api/stocks` → Add/update stock (auth required).

### Stock Transfers
- `POST /api/stock-transfers` → Transfer stock between warehouses (auth required).

### Warehouse Inventory
- `GET /api/warehouse/{id}/inventory` → Paginated items for a specific warehouse (cached).

---

## 🧪 Testing
Run all tests:
```bash
php artisan test
```
- Unit test → Stock update logic.
- Feature test → Successful stock transfer.
- Event test → LowStockDeducted dispatch.

## 📥 Postman Collection
A ready-to-use Postman collection is included:  
👉 [warehouse_api_postman_collection.json](warehouse_api_postman_collection.json)

Import it into Postman, set `{{base_url}}` and `{{token}}` in your Postman environment.
