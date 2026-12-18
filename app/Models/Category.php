<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A category groups related posts, such as PHP or database lessons.
 */
#[Fillable(['name'])]
class Category extends Model
{
    /** One category can be selected by many blog posts. */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
