<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Cms;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsController extends AdminController
{

    // Get all posts
    public function index()
    {
        $data['aGrid'] = CMS::latest()->get();
        return view('admin.cms.index', $data);
    }


    public function manage(Request $request, $id = 0)
    {
        $model = CMS::find($id);
        if ($request->method() == 'POST') {

            $msg = 'Page updated Successfully!';
            if (empty($model->id)) {
                $model = new CMS();
                $msg = 'Page created Successfully!';
            }

            $this->validate($request, [
                'page_name' => 'required',
                'page_title' => 'required',
                'page_content' => 'required',
                'device' => 'required',
                'image' => 'mimes:jpeg,jpg,png|max:1024',
            ]);

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $model->image = uploadMedia($file, 'cms', $model->image ?? '');
            }

            $model->page_name = $request->get('page_name');
            $model->page_title = $request->get('page_title');
            $model->slug = Str::slug($request->get('page_title'));
            $model->page_content = $request->get('page_content');
            $model->device = $request->get('device');          
            $model->save();
            return redirect(ROUTE_CMS)->with('success', $msg);
        }
        $data['model'] = $model;
        return view('admin.cms.form', $data);
    }  
  

   
    public function delete(Request $request)
    {
        $id = $request->get('id');      
        $oldThumb = Cms::onlyTrashed()->where('id', $id)->value('image');
        if ($oldThumb) {
            Storage::delete($oldThumb);
        }
        Cms::onlyTrashed()->where('id', $id)->forceDelete();
        return redirect(ROUTE_POST)->with('success', 'Page Deleted Permanantly!');
    }
   
}
