<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class TestimonialController extends AdminController
{
    // Testimonial index
    public function index()
    {
        $testimonials = Testimonial::latest()->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    // Testimonial Create method
    public function manage(Request $request, $id = 0)
    {
        $model = Testimonial::find($id);
        if ($request->method() == "POST") {

            $this->validate($request, [
                'user_id' => 'required',
                'content' => 'required|max:1500',
                'video_id' => 'required',
            ]);
            if (empty($model->id)) {
                $model = new Testimonial();
            }
            $model->user_id = $request->get('user_id');
            $model->content = $request->get('content');
            $model->video_id = $request->get('video_id');
            $model->status = $request->get('status');
            $model->save();
            return redirect(ROUTE_TESTIMONIALS)->with('success', 'Testimonial created Successfully!');
        }
        $data['model'] = $model;
        $data['aUser'] = User::get();
        return view('admin.testimonials.form', $data);
    }

    // Testimonial toggle method
    public function testimoniToggle($id)
    {
        $testimoni = Testimonial::find($id);
        $testimoni->status = !$testimoni->status;
        $testimoni->save();

        return redirect(ROUTE_TESTIMONIALS)->with('success', STATUS_UPDATED_SUCCESSFULLY);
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

        return redirect(ROUTE_TESTIMONIALS)->with('success', 'Testimonial updated Successfully!');
    }

    public function destroyTestimoni(Request $request, string $id)
    {
        $testimoni = Testimonial::find($id);
        $testimoni->delete();

        return redirect(ROUTE_TESTIMONIALS)->with('success', 'Testimonial Deleted Successfully!');
    }
}
