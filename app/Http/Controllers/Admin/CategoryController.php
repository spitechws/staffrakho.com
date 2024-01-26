<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Category;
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

    // Category create
    public function categoryCreate()
    {
        $data['aParent'] = Category::where('parent_id', 0)->get();
        return view('admin.category.create', $data);
    }

    // Edit Category
    public function editCategory($id)
    {
        $data['aParent'] = Category::where('parent_id', 0)->get();
        $data['category'] = Category::findOrFail($id);
        return view('admin.category.edit', $data);
    }

    //update category
    public function updateCategory(Request $request, $id)
    {

        $this->validate($request, [
            'name' => REQUIRED_MIN4,
        ]);

        Category::where('id', $id)->update([
            'name' => $request->get('name'),
            'slug' => Str::slug($request->get('name')),
            'parent_id' => $request->get('parent_id'),
        ]);

        return redirect(ROUTE_CATEGORY)->with('success', 'Category updated Successfully!');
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

    /**
     * Store a category
     */
    public function categoryStore(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|min:4|unique:categories',

        ]);

        Category::create([
            'name' => $request->get('name'),
            'slug' => Str::slug($request->get('name')),
            'parent_id' => $request->get('parent_id'),
            'status' => '1',
        ]);

        return redirect(ROUTE_CATEGORY)->with('success', 'Category created Successfully!');
    }
}
