@extends('layouts.app')

@section('title', 'All posts')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">The blog</p>
            <h1>All posts</h1>
            <p class="lead">Each row here is one record from the <code>posts</code> table.</p>
        </div>
        <a class="button" href="{{ route('posts.create') }}">Write a post</a>
    </div>

    @if ($posts->isEmpty())
        {{-- An empty database is a useful first state: create a post to see a row appear. --}}
        <section class="empty-state">
            <p class="eyebrow">No posts yet</p>
            <h2>Your first post starts as a form.</h2>
            <p>Submit a title, slug, and body. Then follow the new row back to this list.</p>
            <a class="button" href="{{ route('posts.create') }}">Create the first post</a>
        </section>
    @else
        {{-- The table turns each saved Post model into a row the reader can open or edit. --}}
        <section class="table-card" aria-label="Blog posts">
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Post</th>
                            <th scope="col">Category</th>
                            <th scope="col">Visibility</th>
                            <th scope="col">Last changed</th>
                            <th scope="col"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>
                                    <a class="post-link" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                                    <span class="table-subtitle">/{{ $post->slug }}</span>
                                </td>
                                <td>{{ $post->category?->name ?? 'Uncategorized' }}</td>
                                <td>
                                    <span class="badge {{ $post->is_published ? 'badge-published' : 'badge-draft' }}">
                                        {{ $post->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td>{{ $post->updated_at->format('M j, Y') }}</td>
                                <td class="table-actions">
                                    <a href="{{ route('posts.edit', $post) }}">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination keeps the list useful as the student's sample blog grows. --}}
            @if ($posts->hasPages())
                <div class="pagination-wrap">{{ $posts->links() }}</div>
            @endif
        </section>
    @endif
@endsection
