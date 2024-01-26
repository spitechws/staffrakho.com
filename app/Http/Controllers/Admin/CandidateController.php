<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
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

class CandidateController extends AdminController
{

    // // Get All candidates
    public function index()
    {
        $candidates = User::latest()->where('user_type', 'seeker')->get();

        return view('admin.candidates.index', compact('candidates'));
    }

    /**
     *  Candidate active/deactive method
     */
    public function candidateToggle($id)
    {
        $candidate = User::find($id);
        $candidate->status = !$candidate->status;
        $candidate->save();

        return redirect('/dashboard/candidates')->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    public function editCandidate($id)
    {
        $candidate = User::findOrFail($id);
        $profile = Profile::where('user_id', $id)->get();
        return view('admin.candidates.edit', compact('candidate', 'profile'));
    }

    /**
     * Update the single candidate
     */
    public function updateCandidate(Request $request, string $id)
    {
        $candidate = User::findOrFail($id);

        $request->validate([
            'address' => 'required|min:20|max:255',
            'phone' => 'required|digits:11',
            'experience' => 'required|min:10|max:255',
            'bio' => 'required|min:30|max:450',
        ]);

        Profile::updateOrCreate(
            ['user_id' => $id],
            [
                'address' => request('address'),
                'phone' => request('phone'),
                'gender' => request('gender'),
                'dob' => request('dob'),
                'experience' => request('experience'),
                'bio' => request('bio'),
            ]
        );

        $candidate->update($request->all());

        return redirect()->back()->with('success', 'Info updated Successfully.');
    }

    /**
     *  Delete the single Candidate
     */
    public function destroyCandidate(Request $request, string $id)
    {
        $CandidateTrash = User::find($id);
        $CandidateTrash->delete();
        return redirect('/dashboard/candidates')->with('success', 'Candidate Deleted Successfully!');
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

    /********************
     * Category
     ********************/

    // Category create
    public function categoryCreate()
    {
        $data['aParent'] = Category::where('parent_id', 0)->get();
        return view('admin.category.create', $data);
    }

    // Get all Category
    public function getAllCategory()
    {
        $data['categories'] = Category::latest()->get();
        return view('admin.category.index', $data);
    }

    // Edit Category
    public function editCategory($id)
    {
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

    /**********************
     * Post
     ********************/

    // Get all posts
    public function getAllPosts()
    {
        $posts = Post::latest()->get();

        return view('admin.posts.index', compact('posts'));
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

        // // Retrieve the old Cv filename
        // $oldThumb = Post::where('id', $id)->value('post_thumbnail');

        // // Delete the old Cv file
        // if ($oldThumb) {
        //     Storage::delete($oldThumb);
        // }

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
    public function postDeletePermanantly(Request $request)
    {

        $id = $request->get('id');
        //$post = Post::find($id);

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

    // Testimonial index
    public function testimonials()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    // Testimonial Create method
    public function testimonialCreate()
    {

        return view('admin.testimonials.create');
    }

    // Testimonial Store
    public function testimoniStore(Request $request)
    {
        $this->validate($request, [
            'name' => REQUIRED_MIN4,
            'profession' => REQUIRED_MIN4,
            'content' => 'required|max:1500',
            'video_id' => 'required',
        ]);

        Testimonial::create([
            'name' => $request->get('name'),
            'profession' => $request->get('profession'),
            'content' => $request->get('content'),
            'video_id' => $request->get('video_id'),
            'status' => $request->get('status'),
        ]);

        return redirect('/dashboard/testimonials')->with('success', 'Testimonial created Successfully!');
    }

    // Testimonial toggle method
    public function testimoniToggle($id)
    {
        $testimoni = Testimonial::find($id);
        $testimoni->status = !$testimoni->status;
        $testimoni->save();

        return redirect('/dashboard/testimonials')->with('success', STATUS_UPDATED_SUCCESSFULLY);
    }

    public function editTestimoni($id)
    {
        $testimonial = Testimonial::findOrFail($id);

        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function updateTestimoni(Request $request, $id)
    {

        $this->validate($request, [
            'name' => REQUIRED_MIN4,
            'profession' => REQUIRED_MIN4,
            'content' => 'required|max:1500',
            'video_id' => 'required',
        ]);

        Testimonial::where('id', $id)->update([
            'name' => $request->get('name'),
            'profession' => $request->get('profession'),
            'content' => $request->get('content'),
            'video_id' => $request->get('video_id'),
            'status' => $request->get('status'),

        ]);

        return redirect('/dashboard/testimonials')->with('success', 'Testimonial updated Successfully!');
    }

    public function destroyTestimoni(Request $request, string $id)
    {
        $testimoni = Testimonial::find($id);
        $testimoni->delete();

        return redirect('/dashboard/testimonials')->with('success', 'Testimonial Deleted Successfully!');
    }

    // Setting method
    public function settings()
    {
        return view('admin.settings.index');
    }
}
