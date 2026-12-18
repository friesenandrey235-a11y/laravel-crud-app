# 2. Follow the Create Post button

## Start with one click

Open **Write a post** and look at the address bar: the browser requested `GET /posts/create`. Fill the form and submit it: the browser sends `POST /posts`. Those are two different requests, so Laravel runs two different controller actions.

## Trace the create request

1. `resources/views/posts/partials/form.blade.php` sets the form's action to the named `posts.store` route.
2. `routes/web.php` uses `Route::resource('posts', PostController::class)`. Laravel expands that declaration into seven conventional routes. Run `php artisan route:list --path=posts` to see the map.
3. The POST route calls `PostController::store`.
4. Laravel resolves `PostFormRequest` first. It checks the submitted values before the controller action runs.
5. The controller asks `Post::create(...)` to insert a row, then redirects the browser to `posts.show`.
6. `PostController::show` passes the saved `Post` to `resources/views/posts/show.blade.php`.

This is MVC in the context of the blog: the Model works with post data, the View renders the page, and the Controller coordinates the request and response. The route is the map that sends a URL and HTTP method to the right controller action.

| Browser action | Route | Controller action |
| --- | --- | --- |
| Show all posts | `GET /posts` | `index` |
| Show the blank form | `GET /posts/create` | `create` |
| Save a new post | `POST /posts` | `store` |
| Show one post | `GET /posts/{post}` | `show` |
| Show the edit form | `GET /posts/{post}/edit` | `edit` |
| Save an edit | `PUT` or `PATCH /posts/{post}` | `update` |
| Delete a post | `DELETE /posts/{post}` | `destroy` |

```text
Create Post form -> POST /posts -> route -> Form Request -> controller
                 -> Post model -> SQLite row -> redirect -> post page
```

The redirect is a new browser request. This is why refreshing the result page does not submit the create form a second time.

In this first pass, `{post}` is Laravel's usual numeric model key, such as `/posts/12`. The form also teaches unique slugs, but using a slug in the route is a later extension; separating these ideas keeps route model binding easy to see first.

## Try it

Run `php artisan route:list --path=posts` and find the route for `POST posts`. Match its action to the method in `PostController`.

**Checkpoint:** Why does opening the form use `create`, while submitting it uses `store`? Opening only needs a page; submitting changes the database.
