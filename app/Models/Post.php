<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = ['title', 'content', 'category_id', 'user_id'];

    // Enable timestamps (this is enabled by default in Laravel)
    public $timestamps = true;

    // Define the relationship: Post belongs to Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Define the relationship: Post belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Define the relationship: Post has many Comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
