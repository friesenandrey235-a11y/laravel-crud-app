<form method="POST" action="{{ $formAction }}">
    {{-- Browser forms only send GET or POST; Laravel uses these hidden fields for protection and PUT. --}}
    @csrf
    @if ($isEditing)
        @method('PUT')
    @endif

    <div class="field">
        <label for="title">Title</label>
        <input id="title" name="title" type="text" maxlength="160" value="{{ old('title', $post->title) }}" required aria-describedby="title-help" @if ($errors->has('title')) aria-invalid="true" @endif>
        <p class="field-help" id="title-help">The headline readers see at the top of the post.</p>
        @error('title')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id" required aria-describedby="category-help" @if ($errors->has('category_id')) aria-invalid="true" @endif>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <p class="field-help" id="category-help">A category can have many posts; this post belongs to one.</p>
        @error('category_id')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="slug">URL slug</label>
        <input id="slug" name="slug" type="text" maxlength="180" value="{{ old('slug', $post->slug) }}" required aria-describedby="slug-help" @if ($errors->has('slug')) aria-invalid="true" @endif>
        <p class="field-help" id="slug-help">A unique URL-friendly name, for example <code>my-first-laravel-post</code>. This first version still opens posts by ID.</p>
        @error('slug')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="excerpt">Short introduction <span class="optional-label">(optional)</span></label>
        <input id="excerpt" name="excerpt" type="text" maxlength="300" value="{{ old('excerpt', $post->excerpt) }}" aria-describedby="excerpt-help" @if ($errors->has('excerpt')) aria-invalid="true" @endif>
        <p class="field-help" id="excerpt-help">A sentence that helps a reader decide whether to open the post.</p>
        @error('excerpt')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="body">Post body</label>
        <textarea id="body" name="body" rows="12" required aria-describedby="body-help" @if ($errors->has('body')) aria-invalid="true" @endif>{{ old('body', $post->body) }}</textarea>
        <p class="field-help" id="body-help">Write a few paragraphs. The page displays your text with line breaks.</p>
        @error('body')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="field checkbox-field">
        {{-- A hidden zero means an unchecked box still sends an explicit false value. --}}
        <input type="hidden" name="is_published" value="0">
        <input id="is_published" name="is_published" type="checkbox" value="1" @checked(old('is_published', $post->is_published))>
        <label for="is_published">Publish this post</label>
        <p class="field-help">Leave unchecked to keep it as a draft in this learning app.</p>
        @error('is_published')
            <p class="field-error" role="alert">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button class="button" type="submit">{{ $isEditing ? 'Save changes' : 'Create post' }}</button>
        <a class="text-link" href="{{ $isEditing ? route('posts.show', $post) : route('posts.index') }}">Cancel</a>
    </div>
</form>
