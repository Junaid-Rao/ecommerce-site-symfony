# Ecommerce Site (Symfony)

A Symfony 8 demo ecommerce application with a simple product catalog and CRUD flows.

## What this project does

This project provides a basic web app where you can:
- View a product list
- View product details
- Create a new product
- Edit an existing product
- Delete a product

It uses Doctrine ORM for persistence, Twig for templates, and Symfony Forms for product create/edit pages.

## Tech stack

- PHP 8.4+
- Symfony 8
- Doctrine ORM + Doctrine Migrations
- Twig
- Symfony Form + Validator
- PHPUnit (testing setup included)

## Main routes

- `/` → Home page
- `/product` → Product list
- `/product/new` → Create product
- `/product/{id}` → Product details
- `/product/{id}/edit` → Edit product
- `/product/{id}/delete` → Delete product

## Project structure

- `src/Controller` — HTTP controllers (`HomeController`, `ProductController`)
- `src/Entity` — Doctrine entities (`Product`)
- `src/Form` — Symfony forms (`ProductType`)
- `src/Repository` — Doctrine repositories
- `templates/` — Twig templates
- `config/` — Symfony and package configuration
- `migrations/` — database migrations

## Local setup

### 1) Install dependencies

```bash
composer install
```

### 2) Configure environment

Edit `.env` if needed (database connection, app env, etc.).

### 3) Create database and run migrations

```bash
php bin/console doctrine:database:create --if-not-exists
php bin/console doctrine:migrations:migrate -n
```

### 4) (Optional) Load sample data

```bash
php bin/console doctrine:fixtures:load -n
```

### 5) Run the app

```bash
symfony server:start
```

If Symfony CLI is not installed, use your local PHP server setup targeting `public/`.

## Tests

Run tests with:

```bash
php bin/phpunit
```

## Notes

- This is a starter/demo-style Symfony ecommerce app focused on product management.
- The delete action is currently mapped to a route endpoint and can be further hardened with CSRF + method constraints if needed.
