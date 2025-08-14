<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = ['content', 'category_id', 'post_id', 'user_id'];

    // Enable timestamps (this is enabled by default in Laravel)
    public $timestamps = true;

    // Define the relationship: Comment belongs to Post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
