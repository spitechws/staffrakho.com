<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends AdminController
{

    // Get all Category
    public function index()
    {
        $data['categories'] = Category::latest()->get();
        return view('admin.category.index', $data);
    }    

    public function manage(Request $request, $id = 0)
    {
        $model = Category::find($id);
        if ($request->method() == 'POST') {

            $msg = 'Category updated Successfully!';
            if (empty($model->id)) {
                $model = new Category();
                $msg = 'Category created Successfully!';
                $model->status = 1;
            }

            $this->validate($request, [
                'name' => 'required',
                'image' => 'mimes:jpeg,jpg,png|max:1024',
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $model->image = uploadMedia($file, 'category', $model->image ?? '');
            }

            $model->name = $request->get('name');
            $model->save();
            return redirect(ROUTE_CATEGORY)->with('success', $msg);
        }
        $data['model'] = $model;
        return view('admin.category.form', $data);
    }  
    
    /**
     *  Delete the single Category
     */
    public function destroyCategory(Request $request, string $id)
    {
        Category::find($id)->delete();
        return redirect(ROUTE_CATEGORY)->with('success', 'Category Deleted Successfully!');
    }

    // Category toggle method
    public function categoryToggle($id)
    {
        $categoryToggle = Category::find($id);
        $categoryToggle->status = !$categoryToggle->status;
        $categoryToggle->save();

        return redirect(ROUTE_CATEGORY)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }   

    // Get all Category
    public function subCategory()
    {
        $data['aCategory'] = Category::get();
        $data['aGrid'] = SubCategory::with(['category'])->get();
        return view('admin.sub_category.index', $data);
    }

    // Category create
    public function subCategoryManage(Request $request, $id = 0)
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
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $model->image = uploadMedia($file, 'category', $model->image ?? '');
            }
            $model->save();
            return redirect()->route('adminSubCategory')->with('success', $msg);
        }
        $data['aCategory'] = Category::get();
        $data['title'] = 'Sub Category';
        return view('admin.sub_category.manage', $data);
    }

    public function destroySubCategory(string $id)
    {
        SubCategory::find($id)->delete();
        return redirect()->route('adminSubCategory')->with('success', 'Sub Category Deleted Successfully!');
    }
}
