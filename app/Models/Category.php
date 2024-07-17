<?php

namespace App\Models;

use App\Models\Base\CategoryBase;


class Category extends CategoryBase
{
    public function popularCategories()
    {
        $topCategories = Category::withCount('jobs')
            ->orderBy('jobs_count', 'desc')
            ->take(5)
            ->get();
        return  $topCategories;
    }
}
