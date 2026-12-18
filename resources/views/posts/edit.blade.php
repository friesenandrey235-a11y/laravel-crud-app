@extends('layouts.app')

@section('title', 'Edit ' . $post->title)

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Update · third step of CRUD</p>
            <h1>Edit this post</h1>
            <p class="lead">The existing post fills the same form. Saving sends a <code>PUT</code> update.</p>
        </div>
    </div>

    <section class="form-card">
        {{-- The resource route and hidden method field tell Laravel this form updates a post. --}}
        @include('posts.partials.form', [
            'formAction' => route('posts.update', $post),
            'isEditing' => true,
        ])
    </section>
@endsection
