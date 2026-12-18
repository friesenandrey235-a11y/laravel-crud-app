# 1. Open the project and meet a post

## Start with the app

Run the blog and open **All posts**. If the list is empty, choose **Write a post** and make a short draft. Your goal in this lesson is to find the PHP class and database table that represent the post you just wrote.

## Open these files

- `app/Models/Post.php`
- `app/Http/Controllers/PostController.php`
- `database/migrations/2026_12_18_051358_create_posts_table.php`
- `resources/views/posts/show.blade.php`

## Follow the nouns

`Post` is a PHP class. Laravel's Eloquent ORM (the part that maps PHP objects to database rows) uses it to read and write the `posts` table. The migration describes the table's columns. The controller chooses which post to retrieve or save. The Blade view turns that post into HTML a person can read.

Notice that these are ordinary PHP files with namespaces, imports, classes, methods, and return types. Composer's PSR-4 autoloader maps the `App\` namespace to the `app/` directory, so Laravel can find `App\Models\Post` by its name.

The model's `#[Fillable(...)]` attribute names the fields Laravel may fill from validated form data. That boundary helps avoid accidentally copying every submitted field into a database row.

## Try it

Find the word `title` in the migration, model, form, and show page. Write down what each file does with it. Then change the title of your post in the form and notice that the same value appears on the post page and in the list.

**Checkpoint:** Can you explain the difference between a PHP class (`Post`) and one post row saved in SQLite? The class describes how the app works with posts; each row is one particular post.
