<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Check the post form before either the create or edit action can save it.
 */
class PostFormRequest extends FormRequest
{
    /**
     * This local lesson app leaves the writing flow open so students can follow it.
     * Add authentication and a policy before allowing writes on a public server.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Describe what a valid blog post looks like before it reaches the database.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // A slug identifies a post in its URL, so it must be unique among other posts.
        $slugMustBeUnique = Rule::unique('posts', 'slug');
        $currentPost = $this->route('post');

        // Editing a post may keep its own slug; only another post is a conflict.
        if ($currentPost instanceof Post) {
            $slugMustBeUnique->ignore($currentPost);
        }

        return [
            'title' => ['required', 'string', 'max:160'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'slug' => ['required', 'alpha_dash', 'max:180', $slugMustBeUnique],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string'],
            'is_published' => ['required', 'boolean'],
        ];
    }
}
