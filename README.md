# Project Setup README

This document explains how to set up **Ecommerce App** and **Foodpanda App** Laravel 12 projects for local development, including port numbers, Breeze installation, and database migration.

---

## 1. System Requirements

- PHP >= 8.1
- Composer
- MySQL 
- Node Module npm
- Git

---

## 2. Ecommerce App Setup

### Step 1: Create Laravel Project
```bash
composer create-project laravel/laravel ecommerce-app
cd ecommerce-app
```

### Step 2: Set App Port
- In `.env`, set the URL for local development:
```env
APP_URL=http://127.0.0.1:8000
```
- Run the server:
```bash
php artisan serve --port=8000
```

### Step 3: Install Laravel Breeze
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run dev
```

### Step 4: Configure Database
- In `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Migrate Database
```bash
php artisan migrate
```

### Step 6: Start Server
```bash
php artisan serve --port=8000
```
- Open in browser: http://127.0.0.1:8000

---

## 3. Foodpanda App Setup

### Step 1: Create Laravel Project
```bash
composer create-project laravel/laravel foodpanda-app
cd foodpanda-app
```

### Step 2: Set App Port
- In `.env`:
```env
APP_URL=http://127.0.0.1:8001
```
- Run the server:
```bash
php artisan serve --port=8001
```

### Step 3: Install Laravel Breeze
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run dev
```

### Step 4: Configure Database
- In `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodpanda_db
DB_USERNAME=root
DB_PASSWORD=
```

### Step 5: Migrate Database
```bash
php artisan migrate
```

### Step 6: Start Server
```bash
php artisan serve --port=8001
```
- Open in browser: http://127.0.0.1:8001

---

## 4. Notes

- Ensure both apps have **different session cookies** in `.env`:
```env
SESSION_COOKIE=ecommerce_session   # Ecommerce
SESSION_COOKIE=foodpanda_session   # Foodpanda
```

- For SSO to work, set up **/sso-login routes** and token verification (refer to your SSO documentation).
- Use `window.open()` in Ecommerce dashboard to auto-login Foodpanda.
- Ports 8000 and 8001 are used for local testing, can be changed if needed.

---

## 5. Run Project
- Ecommerce: http://127.0.0.1:8000
- Foodpanda: http://127.0.0.1:8001

After setup, you can implement SSO between the two apps following the documentation.

SESSION_COOKIE=ecommerce_session   # Ecommerce
SESSION_COOKIE=foodpanda_session   # Foodpanda