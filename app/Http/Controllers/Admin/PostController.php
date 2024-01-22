<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\JobPostRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\Job;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{

    // Get all posts
    public function index()
    {
        $posts = Post::latest()->get();

        return view('admin.posts.index', compact('posts'));
    }

    // Post Create method
    public function postCreate()
    {
        return view('admin.posts.create');
    }

    // Post Store
    public function postStore(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|min:4|unique:posts',
            'description' => 'required',
            'post_thumbnail' => 'required|mimes:jpeg,jpg,png|max:1024',
        ]);

        if ($request->hasFile('post_thumbnail'))
        {
            $file = $request->file('post_thumbnail');
            $path = $file->store('uploads', 'public');
            Post::create([
                'title' => $title = $request->get('title'),
                'slug' => Str::slug($title),
                'description' => $request->get('description'),
                'category_id' => $request->get('category_id'),
                'post_thumbnail' => $path,
                'status' => $request->get('status'),
            ]);
        }

        return redirect(ROUTE_POST)->with('success', 'Post created Successfully!');
    }



    // post single show method
    public function readPost($id)
    {
        $post = Post::find($id);
        $featured = Job::where('featured', 1)->get();

        return view('admin.posts.read', compact('post', 'featured'));
    }

    // Show single post
    public function showPost($id)
    {
        $post = Post::findOrFail($id);

        return view('admin.posts.show', compact('post'));
    }

    // Edit single post
    public function editPost($id)
    {
        $post = Post::findOrFail($id);

        return view('admin.posts.edit', compact('post'));
    }

    // Update single post
    public function updatePost(Request $request, $id)
    {

        $this->validate($request, [
            'title' => REQUIRED_MIN4,
            'description' => 'required',
        ]);

        try
        {

            if ($request->hasFile('post_thumbnail'))
            {
                // Retrieve the old Cv filename
                $oldThumb = Post::where('id', $id)->value('post_thumbnail');

                // Delete the old Cv file
                if ($oldThumb)
                {
                    Storage::delete($oldThumb);
                }

                $post_thumbnail = $request->file('post_thumbnail')->store('uploads');
                Post::where('id', $id)->update([
                    'title' => $request->get('title'),
                    'description' => $request->get('description'),
                    'category_id' => $request->get('category_id'),
                    'post_thumbnail' => $post_thumbnail,
                    'status' => $request->get('status'),
                ]);
            }
            else
            {
                Post::where('id', $id)->update([
                    'title' => $request->get('title'),
                    'description' => $request->get('description'),
                    'category_id' => $request->get('category_id'),
                    'status' => $request->get('status'),
                ]);
            }

            return redirect(ROUTE_POST)->with('success', 'Post updated Successfully!');
        }
        catch (\Exception $e)
        {
            return redirect(ROUTE_POST)->with('errors', 'Something goes wrong while uploading file!');
        }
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
        if ($oldThumb)
        {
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
