@extends('layouts.app')

@section('title', 'Write a post')

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">Create · first step of CRUD</p>
            <h1>Write a post</h1>
            <p class="lead">The browser will send these fields to Laravel when you save the form.</p>
        </div>
    </div>

    <section class="form-card">
        {{-- Create and edit share fields so both paths teach the same form behavior. --}}
        @include('posts.partials.form', [
            'formAction' => route('posts.store'),
            'isEditing' => false,
        ])
    </section>
@endsection
