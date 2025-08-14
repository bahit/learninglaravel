<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = ['name', 'description'];

    // Enable timestamps (this is enabled by default in Laravel)
    public $timestamps = true;

    // Define the relationship: Category has many Posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
