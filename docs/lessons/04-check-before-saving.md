# 4. Catch a missing title

## Make the form complain helpfully

Try to create a post without a title. The browser's `required` attribute may stop the empty form before submitting. To see Laravel's server-side validation, temporarily remove `required` from the title input in `form.blade.php`, submit the empty form, then put the attribute back. A person or script can send a request without using this browser form, so the server must check input too.

## Read the rules and the return trip

`PostFormRequest::rules()` describes the accepted shape of a post. The title is required text. The slug must contain URL-friendly letters, digits, dashes, or underscores, and it must be unique. The excerpt may be empty, while the body is required.

If validation fails, Laravel redirects back with the errors and the old input. In `form.blade.php`, `@error` shows the message and `old('title', $post->title)` puts the student's previous input back into the field. This avoids making someone retype the whole post to fix one value.

The same request class is used for creating and updating. When the current route has a post, the unique rule ignores that post's own row. Otherwise, a student could not save an edit without changing a slug that is already theirs. The ignored model comes from route binding, not from a submitted ID.

The controller saves `$request->validated()`, not every value the browser sent. Validation is both a quality check and a clear boundary around the fields this feature accepts.

## Try it

Edit a post but keep its existing slug. It should save. Then edit it and change the slug to another post's slug. It should show a validation message and keep your other form values.

**Checkpoint:** Why does a duplicate slug fail on create but a post's own slug pass on update? The unique rule ignores the current post during its own update.
