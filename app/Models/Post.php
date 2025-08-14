<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = ['title', 'content', 'category_id', 'user_id'];

    // Enable timestamps (this is enabled by default in Laravel)
    public $timestamps = true;
}
