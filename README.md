# Invoicer

A web-based invoicing and client management system built with Laravel, providing features for user authentication, client management, invoice creation (with PDF export), and an admin dashboard. The frontend is powered by Vite and Tailwind CSS.

## Features

- User authentication (login, register, logout)
- Admin dashboard with user management
- Manage clients (CRUD)
- Manage invoices, with per-invoice PDF generation and download
- Role-based access (admin, user)
- Responsive frontend using Tailwind CSS & Vite
- Simple seeders for demo data

## Requirements

- PHP >= 8.2
- Composer
- Node.js + npm
- SQLite (or another DB supported by Laravel)
- XAMPP (on Windows), or any LAMP/LEMP stack

## Installation

1. **Clone and setup**
   ```bash
   git clone <repo-url>
   cd invoicer
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Install JS dependencies & build assets**
   ```bash
   npm install
   npm run build
   ```

5. **Database**
   - Ensure you have an SQLite database at `database/database.sqlite` (or update `.env` to use another database).
   - Run migrations and seeders:
     ```bash
     php artisan migrate --seed
     ```

6. **Run the app (for development)**
   ```bash
   npm run dev
   php artisan serve
   ```

## Usage

- Access the main site at http://localhost:8000
- Register a user or log in as an admin (admins have extra dashboard and user management features)
- Manage clients and invoices
- Generate and download PDF invoices

## Project Structure

- `app/Models`: Eloquent models for User, Client, Invoice, InvoiceItem
- `app/Http/Controllers`: Controllers for all main resources (clients, invoices, auth, admin)
- `resources/views`: Blade templates for the frontend (dashboard, CRUD pages, auth, PDF layout)
- `routes/`: App routes divided into `web.php` and `auth.php`
- `database/`: Factories, migrations & seeders for development/testing
- `public/`, `resources/`: Frontend assets with Tailwind & Vite

## Key Packages

- Laravel Framework 12.x
- barryvdh/laravel-dompdf (for PDF generation)
- Tailwind CSS (frontend styling)
- Vite (asset bundler)

## Testing

Uses PHPUnit. To run tests:
```bash
php artisan test
```

## License

This project uses the [MIT License](https://opensource.org/licenses/MIT).
