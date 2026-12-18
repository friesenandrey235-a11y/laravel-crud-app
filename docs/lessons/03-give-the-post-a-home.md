# 3. Give the post a place to live

## Start with the form fields

Look at the form you just submitted. It asks for a title, a URL slug, an optional introduction, the body, and whether the post is published. Now open `database/migrations/2026_12_18_051358_create_posts_table.php` and match each field to a column.

## Read the table like a design decision

- `title` is required text with a maximum length that matches the form rule.
- `slug` is required and unique, so two posts cannot claim the same address-like name. The current routes still use numeric IDs; switching route binding to slugs is a later exercise.
- `excerpt` is nullable because a post can exist without a short introduction.
- `body` stores the longer text.
- `is_published` is a boolean with a database default of `false`, so new posts begin as drafts.
- `timestamps` adds `created_at` and `updated_at`, which the list uses to show when a post changed.

A migration is PHP code that describes a database change in a repeatable way. `php artisan migrate` applies it to the SQLite file for this local project. The database's unique constraint also protects the slug if another part of the app forgets to validate it.

`Post` is the Eloquent model for that table. Laravel follows the naming convention: `Post` maps to `posts`. Calling `Post::create($request->validated())` inserts the allowed fields and gives the controller a model for the new row.

## Try it

Create two posts with different titles but the same slug. The app should return the second form with a slug error and leave the first post alone. The next lesson follows the validation rule that produces that result.

**Checkpoint:** Why do we have both a Form Request rule and a unique database constraint? The rule can show a friendly error; the constraint protects the data even if a different code path tries to create a duplicate.
