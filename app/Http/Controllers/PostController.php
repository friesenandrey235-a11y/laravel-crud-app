<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostFormRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Coordinate the seven blog pages: forms, post records, and the response pages.
 */
class PostController extends Controller
{
    /**
     * Show the latest posts so the student can inspect every saved database row.
     */
    public function index(): View
    {
        return view('posts.index', [
            // Load each category with the page of posts to avoid one extra query per row.
            'posts' => Post::query()->with('category')->latest()->paginate(10),
        ]);
    }

    /**
     * Display an empty form; the form itself lives in a partial shared with edit.
     */
    public function create(): View
    {
        return view('posts.create', [
            'post' => new Post(),
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Save only validated form fields, then send the browser to the new post.
     */
    public function store(PostFormRequest $request): RedirectResponse
    {
        $post = Post::create($request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Your post has been created.');
    }

    /**
     * Show one post resolved from its URL by Laravel's route model binding.
     */
    public function show(Post $post): View
    {
        return view('posts.show', [
            'post' => $post,
        ]);
    }

    /**
     * Put the selected post into the same form used by the create page.
     */
    public function edit(Post $post): View
    {
        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Apply validated changes, then return to the post the student just edited.
     */
    public function update(PostFormRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->validated());

        return redirect()
            ->route('posts.show', $post)
            ->with('status', 'Your post has been updated.');
    }

    /**
     * Delete the selected row and return to the list of remaining posts.
     */
    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('status', 'Your post has been deleted.');
    }
}
