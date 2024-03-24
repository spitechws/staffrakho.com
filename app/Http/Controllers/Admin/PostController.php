<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Category;
use App\Models\Job;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends AdminController
{

    // Get all posts
    public function index()
    {
        $data['posts'] = Post::latest()->get();
        return view('admin.posts.index', $data);
    }


    public function manage(Request $request, $id = 0)
    {
        $model = Post::find($id);
        if ($request->method() == 'POST') {

            $msg = 'Post updated Successfully!';
            if (empty($model->id)) {
                $model = new Post();
                $msg = 'Post created Successfully!';
            }

            $this->validate($request, [
                'title' => 'required|min:4|unique:posts,id,'.$model->id,
                'description' => 'required',
                'post_thumbnail' => 'mimes:jpeg,jpg,png|max:1024',
            ]);

            if ($request->hasFile('post_thumbnail')) {
                $file = $request->file('post_thumbnail');
                $model->post_thumbnail = uploadMedia($file, 'post', $model->post_thumbnail ?? '');
            }

            $model->title = $request->get('title');
            $model->slug = Str::slug($request->get('title'));
            $model->description = $request->get('description');
            $model->category_id = $request->get('category_id');
            $model->status = $request->get('status');
            $model->save();
            return redirect(ROUTE_POST)->with('success', $msg);
        }
        $data['model'] = $model;
        $data['aCategory'] = Category::get();
        return view('admin.posts.form', $data);
    }


    // post single show method
    public function readPost($id)
    {
        $data['post'] = Post::find($id);
        $data['featured'] = Job::where('featured', 1)->get();
        return view('admin.posts.read', $data);
    }

    // Show single post
    public function showPost($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.posts.show', compact('post'));
    }


    // Delete single post by id
    public function postDestroy(Request $request)
    {
        $id = $request->get('id');
        $post = Post::find($id);
        $post->delete();
        return redirect(ROUTE_POST)->with('success', 'Post Trash Successfully!');
    }

    // Post Restore method
    public function postTrash()
    {
        $posts = Post::onlyTrashed()->get();

        return view('admin.posts.trash', compact('posts'));
    }

    // Post Restore method
    public function postRestore($id)
    {
        Post::onlyTrashed()->where('id', $id)->restore();

        return redirect(ROUTE_POST)->with('success', 'Post restored Successfully!');
    }

    // Post Delete post permanantly method
    public function deletePermanantly(Request $request)
    {

        $id = $request->get('id');
        // Retrieve the old Cv filename
        $oldThumb = Post::onlyTrashed()->where('id', $id)->value('post_thumbnail');

        // Delete the old Cv file
        if ($oldThumb) {
            Storage::delete($oldThumb);
        }

        Post::onlyTrashed()->where('id', $id)->forceDelete();

        return redirect(ROUTE_POST)->with('success', 'Post Deleted Permanantly!');
    }

    // Post toggle method
    public function postToggle($id)
    {
        $post = Post::find($id);
        $post->status = !$post->status;
        $post->save();
        return redirect(ROUTE_POST)->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }
}
