# 6. Make the blog your own

The first complete loop is here: create, read, update, and delete a post. Pick one small extension and trace what would change in the browser, route, validation, controller, model, and database before you edit the code.

## Practice tasks

### Starter: hide drafts from the reading list

The list currently shows both draft and published posts. Change it so readers see only published posts, while the author can still edit drafts. Think about which controller action builds the public list and whether the detail route needs the same rule.

### Next: add an author

Add a user relationship: a user has many posts, and each post belongs to one author. You will need a foreign key in a migration, an Eloquent relationship on both models, and a decision about what happens when an author is removed. Then display the author's name on a post.

### After that: add categories and comments

Use categories to learn many-to-many relationships and a pivot table. Use comments to learn one-to-many relationships and input validation for a second resource.

### Later project: build a small marketplace

Once posts, authors, and comments make sense, keep the same request-to-database path and model marketplace listings, ownership, and orders. The marketplace is the next larger project because those relationships make backend design more visible. A Todo app is a useful short optional CRUD exercise.

## Before calling it production-ready

Add sign-in, authorization policies, CSRF-aware browser flows, rate limits where appropriate, error handling, and automated coverage for the rules you rely on. This starter intentionally leaves accounts and ownership out so a student can first understand one complete resource.

**Checkpoint:** For your extension, can you name the database change and the request path before opening an editor? If so, you are starting to design the feature instead of only copying a pattern.
