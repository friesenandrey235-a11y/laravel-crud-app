<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Follow one blog post through Laravel's MVC and CRUD flow.">
    <title>@yield('title', 'The Post Room · Laravel Learning Project')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- This shared layout gives every page the same navigation and message area. --}}
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ url('/') }}">
                <span class="brand-mark">P</span>
                <span>The Post Room <small>Laravel learning project</small></span>
            </a>

            <nav class="site-nav" aria-label="Main navigation">
                <a href="{{ route('posts.index') }}">All posts</a>
                <a class="nav-cta" href="{{ route('posts.create') }}">Write a post</a>
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('status'))
            <p class="status-message" role="status">{{ session('status') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <p>One small blog, one request at a time: from the browser to Laravel and back.</p>
    </footer>
</body>
</html>
