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
            $msg = 'Message resent successfully!';
            if (empty($model->id)) {
                $model = new Message();
                $msg = 'Message sent successfully!';
            }
            $to = User::where(['user_type' => $request->group])->pluck('id')->toArray();
            $model->message = $request->message;
            $model->group = $request->group;
            $model->to = serialize($to);
            $model->save();
            return redirect()->route('adminMessage')->with('success', $msg);
        }
        $data['title'] = 'Message';
        return view('admin.message.manage', $data);
    }
}
