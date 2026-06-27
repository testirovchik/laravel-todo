# Laravel To-Do App

A simple To-Do list web application built with Laravel 11 and SQLite.

**Features:**
- Add new to-do items via a form
- View all items in a list
- Mark items as completed (with visual distinction — strikethrough, green badge, checkmark)

---

## Requirements

| Tool | Minimum version |
|------|----------------|
| PHP  | 8.2            |
| Composer | 2.x       |
| Git  | any            |

SQLite is used as the database — no external database server needed.

---

## Local Setup

### 1. Clone or copy the project

```bash
git clone <your-repo-url> todo-app
cd todo-app
```

Or just navigate into the `todo-app/` folder if you already have the files.

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Copy the environment file and generate the app key

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Create the SQLite database file

```bash
touch database/database.sqlite
```

### 5. Run the database migrations

```bash
php artisan migrate
```

### 6. Start the development server

```bash
php artisan serve
```

Open your browser at **http://localhost:8000**.

---

## Project Structure

```
todo-app/
├── app/
│   ├── Http/Controllers/TodoController.php   # Handles index, store, toggle
│   ├── Models/Todo.php                       # Todo Eloquent model
│   └── Providers/AppServiceProvider.php
├── bootstrap/
│   ├── app.php                               # Laravel 11 app configuration
│   └── providers.php
├── config/
│   └── database.php                          # SQLite configured as default
├── database/
│   └── migrations/
│       └── 2024_01_01_000000_create_todos_table.php
├── public/
│   └── index.php                             # Web entry point
├── resources/views/
│   ├── layouts/app.blade.php                 # Base HTML layout (Tailwind CDN)
│   └── todos/index.blade.php                 # Main page view
├── routes/
│   └── web.php                               # GET /, POST /todos, PATCH /todos/{id}/toggle
├── .env.example
├── composer.json
└── prompts.md                                # AI workflow documentation
```

---

## How It Works

| Route | Method | Action |
|-------|--------|--------|
| `/` | GET | Show all todos + add form |
| `/todos` | POST | Create a new todo |
| `/todos/{id}/toggle` | PATCH | Toggle completed status |

The `TodoController` uses **route model binding** — Laravel automatically finds the
`Todo` record by its ID from the URL and injects it into the controller method.

---

## Switching to MySQL (optional)

Edit `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=your_password
```

Then run `php artisan migrate`.

---

## Styling

Tailwind CSS is loaded via CDN — no Node.js or `npm run build` required. This is
intentional for simplicity. For a production app, use the Vite + Tailwind pipeline instead.
