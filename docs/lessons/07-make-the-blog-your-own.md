# 7. Make the blog your own

The post flow now includes a relationship: choose a category, save its ID, and render the related category name. Before changing the app, sketch the tables and the request path your feature will need.

## Practice tasks

### Starter: hide drafts from the reading list

The list currently shows both draft and published posts. Change it so readers see only published posts, while an author can still edit drafts. Think about which controller action builds the public list and whether the detail route needs the same rule.

### Next: add an author

Connect posts to Laravel users: one user has many posts, and a post belongs to one author. You will need a foreign key, an Eloquent relationship on each model, and a decision about what happens when a user is removed. Then display the author's name.

Once the relationship is visible, add sign-in and a policy so only the author can edit or delete their posts. This is the next access-control lesson; the current writing pages are open for local practice.

### After that: add comments

Comments are a new resource. A post has many comments, and each comment belongs to one post. Give the comment form its own validation rules and decide which actions belong to readers and which belong to the post author.

### Later project: build a small marketplace

Use the same request-to-database path to model listings, sellers, and orders. The marketplace is the next larger project because ownership and orders build on the relationships learned in the blog. A Todo app is a useful short optional CRUD exercise.

**Checkpoint:** Can you draw the foreign-key arrows before writing the migration? If you can, you are starting with the data relationship the feature needs.
