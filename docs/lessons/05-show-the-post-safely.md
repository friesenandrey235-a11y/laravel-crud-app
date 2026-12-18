# 5. Show the saved post safely

## Read the page you just reached

After saving, open `resources/views/posts/show.blade.php`. It receives a `Post` model from the controller and prints its title, slug, excerpt, body, and draft/published label. The list page uses the same model data to make a row for each post.

Blade's `{{ $post->body }}` escapes HTML before printing it. Try putting `<script>alert('hello')</script>` into a post body: the page should show it as text, not run it as browser code. The `preserve-lines` CSS rule keeps line breaks without rendering the body as trusted HTML.

## Look at the form protections

The post form uses `@csrf`. That hidden token lets Laravel check that a state-changing form came through the app's session. The delete form uses it too.

HTML forms only send GET or POST. Laravel's `@method('PUT')` and `@method('DELETE')` add a hidden `_method` field so Laravel can route an edit or delete to the matching REST-style action. `@csrf` answers “did this form come from the app session?”; method spoofing answers “which kind of change is this?”

All post pages currently require only a post ID, and there are no users or permissions yet. That keeps the first CRUD lesson small. It also means this app is for local learning: do not publish its write forms to the internet until you add authentication and authorization.

## Try it

Add `<b>bold?</b>` to the body of a draft. It should appear literally as text. Then find `@csrf` and `@method('DELETE')` in the delete form and explain what each one contributes.

**Checkpoint:** Why preserve line breaks with CSS instead of printing the body as raw HTML? Escaping keeps user-entered text from becoming executable markup.
