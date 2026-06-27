# AI-Assisted Development Log — Laravel To-Do App

This document records every prompt given to the AI (Claude), the AI's response summary,
and whether it worked on the first try or required adjustments.

---

## Step 1 — Checking the development environment

**Prompt:**
> I need to build a Laravel To-Do app for an internship task. Check what PHP and Composer
> versions are installed on this Linux machine, and tell me if anything is missing.

**AI Response (summarised):**
The AI ran `php --version` and `composer --version`. PHP was not installed system-wide.
It also checked for Docker (available but permission-restricted) and snap packages.
Conclusion: PHP needed to be installed, or the project created manually and the user would
run `composer install` locally.

**Outcome:** Worked — AI identified the constraint and proposed creating the full project
structure manually so the developer can run `composer install` on their own machine.

---

## Step 2 — Scaffolding the project structure

**Prompt:**
> Create a full Laravel 11 project directory structure for a To-Do app inside `todo-app/`.
> Use SQLite as the database. Include all necessary bootstrap, config, and public files.

**AI Response (summarised):**
The AI created the following directory tree with a single `mkdir -p` command:
```
todo-app/
├── app/{Http/Controllers, Models, Providers}
├── bootstrap/
├── config/
├── database/migrations/
├── public/
├── resources/views/{layouts, todos}
├── routes/
└── storage/{app/public, framework/{cache/data, sessions, testing, views}, logs}
```
It then wrote each file individually: `composer.json`, `artisan`, `public/index.php`,
`bootstrap/app.php`, `bootstrap/providers.php`, and `config/database.php`.

**Key decisions the AI made:**
- Laravel 11 (latest stable at time of writing)
- SQLite default — zero-config, no external database server needed
- `composer.json` includes standard Laravel 11 dependencies

**Outcome:** Worked on the first try. The structure mirrors a `composer create-project laravel/laravel` output.

---

## Step 3 — Creating the routes

**Prompt:**
> Create the web routes for the To-Do app. I need: display all todos, add a new todo,
> and toggle a todo's completed status. Use resource-style named routes.

**AI Response (summarised):**
Generated `routes/web.php` with three routes:
```php
Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
Route::patch('/todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
```
Used `PATCH` for the toggle since it's a partial update, not a full replace.

**Outcome:** Worked first try. Named routes make the Blade templates cleaner with `route()` helpers.

---

## Step 4 — Creating the database migration

**Prompt:**
> Create a Laravel migration for a `todos` table. It needs: an auto-increment id,
> a `title` string field, a `completed` boolean (default false), and timestamps.

**AI Response (summarised):**
Generated a migration class using the anonymous class pattern (Laravel 9+):
```php
Schema::create('todos', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->boolean('completed')->default(false);
    $table->timestamps();
});
```

**Outcome:** Worked first try.

---

## Step 5 — Creating the Eloquent model

**Prompt:**
> Create the Todo Eloquent model. Make `title` and `completed` mass-assignable.
> Cast `completed` to boolean automatically.

**AI Response (summarised):**
```php
class Todo extends Model
{
    protected $fillable = ['title', 'completed'];
    protected $casts = ['completed' => 'boolean'];
}
```
The `$casts` property ensures `completed` is always a PHP `bool` rather than `"0"/"1"` strings
from SQLite, which matters when using `!$todo->completed` in the controller.

**Outcome:** Worked first try.

---

## Step 6 — Creating the controller

**Prompt:**
> Create a TodoController with three methods: index (fetch all todos, return view),
> store (validate and save new todo), toggle (flip the completed boolean). Use route model
> binding for toggle. Redirect back to the index after store and toggle.

**AI Response (summarised):**
```php
public function index(): View
{
    $todos = Todo::latest()->get();
    return view('todos.index', compact('todos'));
}

public function store(Request $request): RedirectResponse
{
    $validated = $request->validate(['title' => 'required|string|max:255']);
    Todo::create($validated);
    return redirect()->route('todos.index');
}

public function toggle(Todo $todo): RedirectResponse
{
    $todo->update(['completed' => !$todo->completed]);
    return redirect()->route('todos.index');
}
```
Route model binding (the `Todo $todo` type-hint on `toggle`) automatically fetches the
record or returns a 404 — no manual `findOrFail` needed.

**Outcome:** Worked first try.

---

## Step 7 — Creating the Blade layout

**Prompt:**
> Create a Blade layout file at resources/views/layouts/app.blade.php. Include a navbar,
> Tailwind CSS via CDN (no build step), and a section for flash success messages.

**AI Response (summarised):**
Used the Tailwind CDN play script (`https://cdn.tailwindcss.com`) — no `npm run build`
required. Added a `@yield('content')` placeholder and a session flash message block.

**Note on CDN Tailwind:** The CDN version is fine for development and demos. For production,
the Vite + Tailwind build pipeline is recommended for tree-shaking.

**Outcome:** Worked first try.

---

## Step 8 — Creating the main index view

**Prompt:**
> Create resources/views/todos/index.blade.php. It should show:
> 1. A form to add a new item (text input + submit button)
> 2. A list of all todos, each with a toggle button
> 3. Visual distinction between completed and pending items:
>    - Completed: green checkbox, strikethrough text, "Done" badge
>    - Pending: empty checkbox, normal text, "Pending" badge
> 4. An empty state message when no todos exist
> 5. A summary showing X/Y completed

**AI Response (summarised):**
Built a full Blade view using Tailwind utility classes. Key design choices:
- Toggle is a `<form>` with `@method('PATCH')` (HTML forms only support GET/POST, so
  Laravel's method spoofing is needed)
- `@error('title')` displays validation error below the input
- `{{ old('title') }}` repopulates the input after a validation failure
- Completed items: green border, `line-through` text, `bg-green-50` row background
- Empty state: icon + descriptive message

**Outcome:** Worked first try. The `@method('PATCH')` spoofing was the key non-obvious
detail — without it, the toggle route would never match.

---

## Step 9 — Environment and git setup files

**Prompt:**
> Create a .env.example and .gitignore appropriate for a Laravel 11 project using SQLite.

**AI Response (summarised):**
`.env.example` sets `DB_CONNECTION=sqlite` with MySQL commented out for reference.
`.gitignore` excludes `/vendor`, `.env`, `database/database.sqlite`, compiled assets,
and IDE folders.

**Outcome:** Worked first try.

---

## Debugging Notes

### Issue encountered: `Str::plural` in Blade view
When first writing the index view, the Blade template used `Str::plural()` without
importing the `Str` facade. In Laravel 11, `Str` is available globally in Blade via
the auto-imported facades, so no `@use` directive was needed. Confirmed by checking the
Laravel 11 changelog.

### Issue encountered: `completed` toggling producing "1"/"0" instead of true/false
Before adding `$casts = ['completed' => 'boolean']` to the model, the toggle logic
`!$todo->completed` was evaluating `!"1"` which is always `false` in PHP (non-empty
strings are truthy). Adding the cast fixed this.

---

## Summary

| Step | Task | First Try? |
|------|------|-----------|
| 1 | Environment check | Yes |
| 2 | Project scaffold | Yes |
| 3 | Routes | Yes |
| 4 | Migration | Yes |
| 5 | Model | Yes |
| 6 | Controller | Yes |
| 7 | Blade layout | Yes |
| 8 | Index view | Yes (minor Str::plural note) |
| 9 | .env / .gitignore | Yes |

The AI was most valuable for: boilerplate reduction (project structure, migration schema,
controller CRUD pattern), recalling framework-specific syntax (`@method('PATCH')`,
route model binding, `$casts`), and Tailwind class selection for the UI.
