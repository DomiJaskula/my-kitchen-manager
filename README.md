# My Kitchen

My Kitchen tracks fridge inventory and helps find recipes based on ingredients on hand. Recipes can be searched, filtered, and rated, but the application does not track expiration dates or support meal scheduling.

![My Kitchen Dashboard](docs/home-dashboard.png)

## Features

### Home Dashboard

- Shows fridge, recipe, and low-stock counts.
- Lists items with a quantity of two or less.
- Suggests up to four recipes, ranked by the total quantity of matching ingredients in the fridge.
- Provides shortcuts to add fridge items and recipes.

### Fridge Inventory

- Add and edit items with a name, category, and quantity.
- Search by item name and filter by category.
- Adjust quantities inline or remove items. Decrementing an item at quantity one removes it.

![Fridge Dashboard](docs/fridge-dashboard.png)

### Recipe Discovery and Ingredient Matching

- Create, edit, and view recipes with descriptions, ingredients, keywords, preparation and cooking times, servings, difficulty, and recipe type.
- Search recipe names, descriptions, ingredients, and keywords.
- Filter by category, recipe type, difficulty, total cooking time, personal rating, and ingredients available in the fridge.
- Ingredient matching uses case-insensitive exact names.
- Rate recipes from one to five stars.

![Recipe Dashboard](docs/recipe-dashboard.png)

## Tech Stack

| Area | Technology |
| --- | --- |
| Runtime | PHP 8.3 or later |
| Framework | Laravel 13, Livewire, Blade |
| Styling and assets | Tailwind CSS 4, Vite, Instrument Sans |
| Data | Laravel Eloquent, SQLite by default |
| Tests | Pest |

## Getting Started

### Prerequisites

- PHP 8.3 or later with `pdo_sqlite`, `dom`, `xml`, and `mbstring` extensions
- Composer
- Node.js and npm

### Install

```bash
git clone https://github.com/DomiJaskula/my-kitchen-manager.git
cd my-kitchen-manager
cp .env.example .env
composer install
touch database/database.sqlite
php artisan key:generate
php artisan migrate --seed
npm install
```

The example environment uses SQLite. The seed command adds sample fridge items and recipes.

### Run

Start the Laravel server in one terminal:

```bash
php artisan serve
```

Start Vite in another terminal:

```bash
npm run dev
```

Open the URL printed by `php artisan serve`, usually `http://127.0.0.1:8000`.

Run the test suite with:

```bash
composer test
```

## Project Structure

```text
app/        HTTP controllers, Livewire components, and Eloquent models
database/   Migrations, seeders, and factories
resources/  Blade views, CSS, and JavaScript
routes/     Web routes
public/     Web entry point and static assets
tests/      Pest tests
```
