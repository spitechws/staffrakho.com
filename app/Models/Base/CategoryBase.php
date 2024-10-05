<?php

namespace App\Models\Base;

use App\Models\Category;
use App\Models\Job;
use App\Models\JobExperience;
use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

abstract class CategoryBase extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $hidden = ['created_at', 'updated_at'];
    protected $guarded = [];

    protected $fillable = [
        'name',
        'slug',
        'status',
        'image'
    ];

    public function rules()
    {
        return [
            'name' => 'required',
            'slug' => 'required',
            'status' => 'required',
        ];
    }

    public function subCategories()
    {
        return $this->hasMany(Category::class, 'category_id', 'id');
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function candidate()
    {
        return $this->hasMany(JobExperience::class);
    }
}
