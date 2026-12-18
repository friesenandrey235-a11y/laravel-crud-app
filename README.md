# The Post Room

The Post Room is a small blog built to teach the backend of a Laravel application by following one post from the browser to the database and back. It is a working CRUD app and a guided code-reading exercise: create a post, inspect what Laravel did, then edit and delete it.

The explanations, code comments, and interface are in English for the public Laravel community. A short Russian guide is available in [`docs/ru/README.md`](docs/ru/README.md).

## Start the blog locally

You need PHP 8.3 or newer, Composer, and the PHP SQLite extension. This app uses plain CSS served from `public/`, so Node.js is not required for the first lesson.

```bash
git clone https://github.com/friesenandrey235-a11y/laravel-crud-app.git
cd laravel-crud-app
composer install
```

Copy `.env.example` to `.env` if you do not already have one. If `database/database.sqlite` does not exist yet, create an empty file there. For example, in PowerShell:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
```

Then prepare the local app and start Laravel:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open the local address printed by `artisan serve`. Choose **Write your first post** and follow the request through the lessons in [`docs/README.md`](docs/README.md).

The starter categories are added by the seeder. Your posts and the SQLite database file stay on your machine; they are not part of the public GitHub repository.

## Follow one post through the app

When you submit the blog form, Laravel carries the post through a handful of files. Each file has one job, and the lessons connect them in the order the request meets them.

1. The browser sends the form to `POST /posts`.
2. [`routes/web.php`](routes/web.php) connects that URL to the `store` action.
3. [`PostFormRequest.php`](app/Http/Requests/PostFormRequest.php) checks the title, category, slug, excerpt, body, and publication flag.
4. [`PostController.php`](app/Http/Controllers/PostController.php) asks the `Post` model to save the validated fields.
5. [`Post.php`](app/Models/Post.php) represents the row stored in SQLite; [`create_posts_table.php`](database/migrations/2026_12_18_051358_create_posts_table.php) describes its fields.
6. The post's `category_id` foreign key points to a row represented by [`Category.php`](app/Models/Category.php). A category can have many posts; a post belongs to one category.
7. A Blade page displays the saved post and its category, with links to edit or delete it.

This sequence is the main learning model: look at what the person does, follow the request, and inspect the database result. The code comments explain the intent of meaningful blocks; the lessons explain why each layer exists and what changes as data moves through it.

## What the first version teaches

| Blog action | What to look at | Backend idea |
| --- | --- | --- |
| Open the post list | `index` route and `PostController::index` | HTTP GET, route names, querying and pagination |
| Open the new-post form | `create` route and `posts/create.blade.php` | A page can be a response without changing the database |
| Submit a new post | `store`, `PostFormRequest`, `Post::create` | POST, validation, a foreign key, persistence |
| Open or edit a post | `show`, `edit`, and the `{post}` route value | Route model binding and passing data to a view |
| Save an edit | `update` and the shared form partial | PUT, method spoofing, unique rules during updates |
| Delete a post | `destroy` and the delete form | DELETE, CSRF protection, redirect-after-write |

The first version began with one `posts` table. This chapter adds a small `categories` table so the learner can see a one-to-many relationship without introducing authors or accounts yet. It uses Laravel's resource controller and Eloquent directly; a service or repository layer would hide useful beginner steps here.

## Project map

```text
app/Http/Controllers/       Coordinate a request and choose the response
app/Http/Requests/          Validate post form input
app/Models/                 Represent post rows with Eloquent
database/migrations/        Describe posts and categories over time
database/seeders/           Add starter categories for the post form
resources/views/layouts/    Share the page frame and navigation
resources/views/posts/      Render the list, form, and post page
routes/web.php              Connect browser URLs to controller actions
public/css/                 Keep the first frontend lesson build-tool free
docs/                       Walk through this exact blog feature
```

The first database migration gives a post a title, unique slug, optional excerpt, body, publication flag, and timestamps. A draft and a published post both stay visible in this learning app so the CRUD flow remains easy to inspect; filtering public posts is an exercise, not a hidden behavior.

## Where to go next

- Read the lessons in [`docs/README.md`](docs/README.md), then make one small change yourself.
- Add authors, categories, and comments to the blog to learn Eloquent relationships and foreign keys.
- Add sign-in and policies before making post-writing pages available on a public server. The starter app intentionally has no authentication.
- After the blog, build a small marketplace to practice listings, ownership, and orders. A Todo app can be a shorter optional CRUD exercise along the way.

## Project status

This is a local educational starter, not a production-ready publishing platform. In particular, its post forms are open and its published flag is currently displayed rather than used to restrict the post list. Keep it local until you add authentication, authorization, and the access rules you intend to teach.
