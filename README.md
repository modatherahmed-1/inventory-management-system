# Inventory Management System

A web-based inventory management application built with Laravel. It helps warehouse teams manage products, monitor stock levels, record purchases and sales, and track every stock movement.

## Features

- **Authentication & roles:** login, registration, logout, and role-based access for warehouse managers (admins) and employees.
- **Dashboard:** overview of products, stock status, today's sales and purchases, weekly sales, and recent transactions.
- **Product & category management:** manage products and categories, including archive and restore workflows.
- **Inventory monitoring:** search and filter products by availability, low-stock status, and out-of-stock status.
- **Purchases:** record supplier purchases, purchase items, and automatically increase product stock.
- **Sales:** create customer sales, calculate invoice totals, and automatically deduct stock.
- **Stock movement history:** view stock-in and stock-out records linked to their source transactions.
- **Customer & supplier management:** maintain customer and supplier records.
- **Data integrity:** database transactions and row-level locking protect stock updates during concurrent sales.
- **Validation & authorization:** Form Request validation and role middleware protect application actions.

## Tech Stack

- PHP 8.3+
- Laravel 13
- MariaDB / MySQL
- Blade
- Tailwind CSS 4
- Alpine.js
- Vite
- Docker (used to run the database locally during development)

## Requirements

- PHP 8.3 or later with the required Laravel extensions
- Composer
- Node.js and npm
- MariaDB or MySQL
- Git

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/modatherahmed-1/inventory-management-system.git
cd inventory-management-system
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment

Create your local environment file:

```bash
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Create a database

Create a MariaDB/MySQL database named `inventory`, then configure the database values in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory
DB_USERNAME=root
DB_PASSWORD=
```

Update the username and password to match your own database configuration.

> The repository does not include a Docker Compose configuration. You can use a local MariaDB/MySQL installation or run the database in your own Docker container.

### 5. Run migrations and seed sample data

```bash
php artisan migrate --seed
```

The seeder creates sample warehouse data and a demo administrator account:

- **Email:** `admin@warehouse.com`
- **Password:** `12345678`

These credentials are for local development/demo purposes only. Change the password immediately and do not use the seeded credentials in a production environment.

### 6. Build frontend assets

```bash
npm run build
```

For frontend development with Vite, use:

```bash
npm run dev
```

### 7. Start the Laravel development server

```bash
php artisan serve
```

Open [http://localhost:8000](http://localhost:8000) in your browser.

## Roles

| Role | Access |
| --- | --- |
| Warehouse Manager (Admin) | Manage products, categories, suppliers, customers, and purchases; access administrative actions and the full inventory workflow. |
| Employee | Access day-to-day inventory operations, view products and stock movements, create sales, and add customers. |

New users who register through the application are assigned the employee role by default.

## Important Inventory Workflow

- Recording a purchase creates a purchase invoice and its items, increases the related products' stock, and records stock-in movements.
- Recording a sale creates a sales invoice and its items, decreases product stock, and records stock-out movements.
- Sale item prices are taken from the product's stored selling price at the time of the sale.
- Purchase item prices are supplied when recording the purchase.
- Sales check available stock inside a database transaction. If an item cannot be fulfilled, the transaction is rolled back so partial stock changes are not saved.

## Project Structure

```text
app/
  Http/
    Controllers/   # Application request handling and business logic
    Requests/      # Form Request validation
  Models/          # Eloquent models and relationships
  Http/Middleware/ # Role-based access middleware

database/
  migrations/      # Database schema
  seeders/         # Demo data

resources/
  views/            # Blade pages and layouts
  css/
  js/

routes/
  web.php           # Web routes
```

## Security Notes

- Never commit your local `.env` file or real credentials.
- Keep `APP_DEBUG=false` in production.
- Replace the demo administrator password before using the application beyond local testing.
- Configure database credentials and other environment-specific settings for your own machine.

## Author

**Modather Ahmed**

GitHub: [@modatherahmed-1](https://github.com/modatherahmed-1)


## Screenshots

### Dashboard
![Dashboard](screenshots/Dashboard.png)

### Products
![Products](screenshots/Products.png)

### Sales Invoices
![Sales Invoices](screenshots/Sales.png)

### Stock Movement History
![Stock Movement History](screenshots/Stock-movement.png)
