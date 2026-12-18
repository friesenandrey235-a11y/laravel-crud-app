# Learn by following a post

The blog is the lesson, not just a demo beside the lesson. Start in the browser, do one thing to a post, then open the files that handled that exact action. You do not need to memorize the whole framework before you can explain one request.

## The route through the lessons

1. [Open the project and meet a post](lessons/01-your-first-post.md) — see how the PHP files fit together around the blog.
2. [Follow the Create Post button](lessons/02-follow-the-request.md) — trace a browser form through an HTTP request and the MVC layers.
3. [Give the post a place to live](lessons/03-give-the-post-a-home.md) — connect fields in the form to a migration, SQLite columns, and an Eloquent model.
4. [Catch a missing title](lessons/04-check-before-saving.md) — see validation errors, old form input, unique slugs, and the create/update difference.
5. [Show the saved post safely](lessons/05-show-the-post-safely.md) — read a Blade page and understand escaping, CSRF tokens, and HTML form methods.
6. [Connect posts to categories](lessons/06-post-categories-and-relationships.md) — follow a foreign key through the form and learn `belongsTo` and `hasMany`.
7. [Make the blog your own](lessons/07-make-the-blog-your-own.md) — practice a small change, then plan the next project steps.

## A good way to study each lesson

Before reading the explanation, predict what the blog will do. For example: if two posts use the same slug, should the second one save? Then follow the named files and compare your prediction with the code. Change one thing locally and see which other part of the blog notices.

Each lesson includes a concrete action, the files to open, a short explanation of the concepts as they appear, and a small task with an expected result. The code comments explain the purpose of meaningful blocks. They leave room for you to read the code and form your own model instead of paraphrasing every line.

## Start here in the code

Open `resources/views/posts/partials/form.blade.php`, find the `Create post` button, and ask: what URL receives this form? Then trace it through `routes/web.php`, `PostFormRequest`, `PostController::store`, and `Post::create`.

When you want to see the URLs Laravel generated from the resource declaration, run:

```bash
php artisan route:list --path=posts
```

The starter code follows Laravel's resource controller, Form Request, Eloquent, migration, and Blade conventions. The [Laravel documentation](https://laravel.com/docs) is a useful reference after you have seen each idea working in the blog.
