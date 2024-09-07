<?php

namespace App\Models\Base;

use App\Custom\BaseModel;
use App\Models\User;

abstract class MessageBase extends BaseModel
{
    protected $table = 'message';
    protected $fillable = [
        'channel_id',
        'from_id',
        'to_id',
        'message',
        'read_status',
        'attachment',
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    public function rules()
    {
        return [
            'channel_id' => 'required',
            'from_id' => 'required',
            'to_id' => 'required',
            'message' => 'required',
            'read_status' => 'required',
            'attachment' => 'max:191',
        ];
    }

    public function search($request)
    {
        $channel_id = $request->get('channel_id');
        $from_id = $request->get('from_id');
        $to_id = $request->get('to_id');
        $aWhere = [];
        if (!empty($channel_id)) {
            $aWhere[] = ['channel_id', 'LIKE', '%' . $channel_id . '%'];
        }
        if (!empty($from_id)) {
            $aWhere[] = ['from_id', '=', $from_id];
        }
        if (!empty($to_id)) {
            $aWhere[] = ['to_id', '=', $to_id];
        }
        $data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }

    public function fromUser(){
        return $this->belongsTo(User::class,'from_id','id');
    }

    public function toUser(){
        return $this->belongsTo(User::class,'to_id','id');
    }
}
