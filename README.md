# Form Builder

A fresh Laravel project implementing a dynamic multi-domain Form Builder CRUD.

As of April 16, 2026, this workspace was scaffolded from the latest `laravel/laravel` starter resolved by Composer: `v13.2.0`, with `laravel/framework v13.5.0`.

## Features

- Form CRUD with:
  - `name`
  - `domain`
  - `schema` stored as JSON
- Multi-domain support with:
  - `Domain A`
  - `Domain B`
- Dynamic builder UI using Blade + jQuery + jQuery UI Sortable
- Drag-and-drop field ordering with automatic priority recalculation
- Naming convention enforcement:
  - field names in `snake_case`
  - CSS classes in `fb-{type}-{name}`
  - IDs in `fb_{name}`
- Conditional logic stored in JSON and applied with jQuery
- Live preview in the builder
- Blade export generation with embedded CSS and jQuery
- Seeded sample form

## JSON Shape

Each field is normalized into a structure like:

```json
[
  {
    "name": "first_name",
    "label": "First Name",
    "type": "text",
    "value": "",
    "class": "fb-text-first_name",
    "id": "fb_first_name",
    "priority": 1,
    "options": null,
    "conditions": null
  }
]
```

## Main Files

- `app/Models/Form.php`
- `app/Http/Controllers/FormController.php`
- `app/Support/FormSchema.php`
- `database/migrations/2026_04_16_054442_create_forms_table.php`
- `database/seeders/DatabaseSeeder.php`
- `routes/web.php`
- `resources/views/forms/*.blade.php`

## Run Locally

1. Install PHP dependencies:

```bash
composer install
```

2. Confirm the app uses SQLite and the bundled database file:

```bash
grep '^DB_' .env
```

3. Run migrations and seed the sample form:

```bash
php artisan migrate:fresh --seed
```

4. Start the app:

```bash
php artisan serve
```

5. Open:

```text
http://127.0.0.1:8000/forms
```

## Routes

- `GET /forms`
- `GET /forms/create`
- `POST /forms`
- `GET /forms/{form}`
- `GET /forms/{form}/edit`
- `PUT /forms/{form}`
- `DELETE /forms/{form}`
- `POST /forms/{form}/export`

## Exported Blade Files

Exported forms are written to:

```text
resources/views/exports/forms/form_{id}.blade.php
```

## Test

```bash
php artisan test
```

Current verification completed successfully with:

- `php artisan migrate:fresh --seed`
- `php artisan test`
- `php artisan view:cache`
