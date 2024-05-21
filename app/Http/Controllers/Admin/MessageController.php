<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends AdminController
{

    public function index()
    {
        $data['aGrid'] = Message::latest()->get();
        return view('admin.message.index', $data);
    }

    public function manage(Request $request, $id = 0)
    {
        $model = Message::find($id);
        $data['model'] = $model;
        if ($request->method() == 'POST') {
            
            $this->validate($request, [
                'summary' => 'required|max:100',
                'message' => 'required',
            ]);

            $msg = 'Message resent successfully!';
            if (empty($model->id)) {
                $model = new Message();
                $msg = 'Message sent successfully!';
            }
            $model->summary = $request->summary;
            $model->message = $request->message;
            $model->group = $request->group;
            $model->video =  $request->video;
            $model->page_display =  $request->page_display;
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $model->image = uploadMedia($file, 'message', $model->image ?? '');
            }
            $model->save();
            return redirect()->route('adminMessage')->with('success', $msg);
        }
        $data['title'] = 'Message';
        return view('admin.message.manage', $data);
    }
}
