<?php

namespace App\Models;

use App\Models\Base\CategoryBase;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends CategoryBase
{
    use HasFactory;

    protected $guarded = [];

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
