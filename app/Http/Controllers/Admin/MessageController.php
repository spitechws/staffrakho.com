<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MessageController extends AdminController
{
    // Get all Category
    public function index()
    {
        $data['aCategory'] = Category::get();
        $data['aGrid'] = SubCategory::latest()->get();
        return view('admin.message.index', $data);
    }

    // Category create
    public function manage(Request $request, $id = 0)
    {
        $model = SubCategory::with(['category'])->where(['id' => $id])->first();
        $data['model'] = $model;
        if ($request->method() == 'POST') {
            $msg = 'Sub Category updated Successfully!';
            if (empty($model->id)) {
                $model = new SubCategory();
                $msg = 'Sub Category created Successfully!';
            }
            $model->name = $request->name;
            $model->slug = Str::slug($request->name);
            $model->category_id = $request->category_id;
            $model->save();
            return redirect()->route('adminSubCategory')->with('success', $msg);
        }
        $data['aCategory'] = Category::get();
        $data['title'] = 'Sub Category';
        return view('admin.message.manage', $data);
    }
}
