@extends('layouts.app')

@section('title', 'Learn Laravel by building a blog')

@section('content')
    <section class="hero">
        <div class="hero-grid">
            <div>
                <p class="eyebrow">A Laravel learning project</p>
                <h1>Build a blog. Follow every post.</h1>
                <p class="hero-copy">
                    Start with a real action: write a post, save it, edit it, and delete it.
                    As you go, follow its data through Laravel's routes, validation, controller,
                    database, and Blade pages.
                </p>
                <div class="hero-actions">
                    <a class="button" href="{{ route('posts.index') }}">Explore the posts</a>
                    <a class="button button-secondary" href="{{ route('posts.create') }}">Write your first post</a>
                </div>
            </div>

            {{-- This simple flow preview makes the MVC path visible before opening the code. --}}
            <aside class="flow-card" aria-label="The request path">
                <h2>Where does a new post go?</h2>
                <div class="flow-step"><strong>Write post</strong><span>browser form</span></div>
                <div class="flow-step"><strong>POST /posts</strong><span>web route</span></div>
                <div class="flow-step"><strong>PostFormRequest</strong><span>checks fields</span></div>
                <div class="flow-step"><strong>category_id</strong><span>links two rows</span></div>
                <div class="flow-step"><strong>PostController</strong><span>saves the post</span></div>
                <div class="flow-step"><strong>posts table</strong><span>keeps the row</span></div>
                <div class="flow-step"><strong>Post page</strong><span>shows post + category</span></div>
            </aside>
        </div>
    </section>

    <section class="learning-section" id="learning-path">
        <div class="section-heading">
            <p class="eyebrow">A story through the code</p>
            <h2>Each lesson follows the same post.</h2>
            <p class="lead">See the code where the blog uses it, then try a small change while the flow is still fresh.</p>
        </div>

        <div class="lesson-grid">
            <article class="lesson-card">
                <span class="lesson-number">01 · OPEN THE BLOG</span>
                <h3>Find the pieces</h3>
                <p>Meet the PHP classes that make up one blog post feature, and learn how Laravel finds them.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">02 · CREATE A POST</span>
                <h3>Follow the request</h3>
                <p>Trace the create form from <code>GET /posts/create</code> to the <code>POST /posts</code> action.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">03 · SAVE THE STORY</span>
                <h3>Shape the post table</h3>
                <p>See why a post has a title, unique slug, optional excerpt, body, and publication flag.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">04 · CHECK THE FORM</span>
                <h3>Handle useful mistakes</h3>
                <p>Try a missing title or duplicate slug and follow Laravel back to the form with an error.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">05 · READ THE POST</span>
                <h3>Render a safe page</h3>
                <p>Use Blade layouts, escaped post content, CSRF protection, and method spoofing.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">06 · CONNECT POSTS</span>
                <h3>Choose a category</h3>
                <p>Follow a foreign key and see how one category can belong to many posts.</p>
            </article>
            <article class="lesson-card">
                <span class="lesson-number">07 · MAKE IT YOURS</span>
                <h3>Choose the next change</h3>
                <p>Add authors and comments, then build toward a small marketplace after the blog.</p>
            </article>
        </div>

        <p class="notice">
            The blog keeps sign-in out of the first lesson so the CRUD path stays visible.
            Add authentication and authorization before deploying its write pages publicly.
        </p>
    </section>
@endsection
