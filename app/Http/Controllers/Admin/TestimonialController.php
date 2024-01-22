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

class TestimonialController extends Controller
{
    // Testimonial index
    public function index()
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
}
