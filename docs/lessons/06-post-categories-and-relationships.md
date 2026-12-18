# 6. Connect posts to categories

## Start with the form

Run the app after seeding and choose **Write a post**. The Category menu contains three starter choices. Pick **Laravel Basics** and save the post. Its category appears beside the post in the list and on its page.

The menu submits a `category_id`, such as `2`. It does not submit the category name as part of the post. That ID is the link between two database rows.

## Read the two tables

Open `database/migrations/2026_12_18_053228_create_categories_table.php` and `database/migrations/2026_12_18_053230_add_category_id_to_posts_table.php`.

The first migration creates the `categories` table. Its unique index prevents two rows from having the same category name. The second adds `category_id` to `posts` and declares it as a foreign key. A foreign key is a database rule saying that a value in one table must refer to a real row in another table. Here, every non-null `posts.category_id` must match a category ID.

`category_id` is nullable in the schema so posts written before this lesson remain valid when the new migration runs. The post form and `PostFormRequest` now require a category for every new save. An older uncategorized post appears as **Uncategorized** until it is edited and assigned one. `nullOnDelete()` also means a post can stay in the database if its category is ever removed; its category link becomes empty.

The form gets its choices from `CategorySeeder`. The seeder inserts each starter category only once, so running `php artisan db:seed` again does not create duplicate names. `DatabaseSeeder` is Laravel's entry point for seeders.

## Read the Eloquent relationship

Open `app/Models/Post.php` and `app/Models/Category.php`:

- A post `belongsTo` one category. Its `category_id` column stores the link.
- A category `hasMany` posts. Laravel looks for `category_id` on the posts table.

These methods let the app write `$post->category` or `$category->posts` instead of manually looking up matching IDs. In `PostController::index`, `with('category')` loads categories along with the page of posts. Without it, showing the category name for every row can trigger one extra database query per post; loading the relationship up front avoids that N+1 query pattern.

## Follow the category through the request

1. The select in `resources/views/posts/partials/form.blade.php` submits `category_id`.
2. `PostFormRequest` checks that the value is an integer matching a row in `categories`.
3. The validated ID is mass-assigned to `Post` because it is listed in the model's `#[Fillable(...)]` attribute.
4. SQLite checks the foreign key when it saves the row.
5. The controller loads the category relationship, and Blade displays its name.

## Try it

Add `Security Basics` to the names in `CategorySeeder`, then run:

```bash
php artisan db:seed
```

Open the post form again. The new category should appear in the menu. Rename an existing category in the seeder and run it once more: because the seeder finds categories by name, a renamed entry is a new row. That is a useful chance to inspect why stable category identifiers matter.

**Checkpoint:** If a category name changes, how many post rows need to change? None: each post stores the category ID, and the displayed name comes from the related category row.
