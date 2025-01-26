<?php

namespace App\Http\Controllers\Admin;

use App\Custom\AdminController;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends AdminController
{

    public function index()
    {
        $data['aGrid'] = Notification::latest()->get();
        return view('admin.message.index', $data);
    }

    public function manage(Request $request, $id = 0)
    {
        $model = Notification::find($id);
        $data['model'] = $model;
        if ($request->method() == 'POST') {
            $this->validate($request, [
                'title' => 'required|max:100',
                'message' => 'required',
            ]);
            $msg = 'Notification resent successfully!';
            if (empty($model->id)) {
                $model = new Notification();
                $msg = 'Notification sent successfully!';
            }
            $model->title = $request->title;
            $model->message = $request->message;
            $model->category = $request->category;
            if ($model->save()) {
                return redirect()->route('adminMessage')->with('success', $msg);
            }
        }
        $data['title'] = 'Message';
        return view('admin.message.manage', $data);
    }
}
