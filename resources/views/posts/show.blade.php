@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="detail-card">
        <header class="detail-heading">
            <div>
                <p class="eyebrow">A post from the blog</p>
                <h1>{{ $post->title }}</h1>
                <p class="table-subtitle">/{{ $post->slug }}</p>
                <p class="category-line">Filed under <span class="badge badge-category">{{ $post->category?->name ?? 'Uncategorized' }}</span></p>
            </div>
            <span class="badge {{ $post->is_published ? 'badge-published' : 'badge-draft' }}">
                {{ $post->is_published ? 'Published' : 'Draft' }}
            </span>
        </header>

        @if ($post->excerpt)
            <p class="post-excerpt">{{ $post->excerpt }}</p>
        @endif

        {{-- Curly braces escape HTML; the CSS preserves line breaks without trusting raw markup. --}}
        <div class="post-body preserve-lines">{{ $post->body }}</div>

        <footer class="detail-actions">
            <a class="button button-secondary" href="{{ route('posts.index') }}">Back to all posts</a>
            <a class="button" href="{{ route('posts.edit', $post) }}">Edit post</a>

            {{-- DELETE is represented by a POST form because browser forms do not send DELETE. --}}
            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                @csrf
                @method('DELETE')
                <button class="button button-danger" type="submit">Delete post</button>
            </form>
        </footer>
    </article>
@endsection
