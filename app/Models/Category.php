<?php

namespace App\Models;

use App\Models\Base\CategoryBase;


class Category extends CategoryBase
{
    public function popularCategories()
    {
        return Category::withCount('jobs')
            ->orderBy('jobs_count', 'desc')
            ->get();
    }
}
