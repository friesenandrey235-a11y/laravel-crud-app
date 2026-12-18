<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A blog post is the database record the student follows through each CRUD page.
 */
#[Fillable(['title', 'slug', 'excerpt', 'body', 'is_published'])]
class Post extends Model
{
    /** Keep checkbox values consistent when a post leaves the database. */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }
}
