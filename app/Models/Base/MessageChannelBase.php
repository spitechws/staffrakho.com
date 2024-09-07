<?php

namespace App\Models\Base;

use App\Custom\BaseModel;

abstract class MessageChannelBase extends BaseModel
{
    protected $table = 'message_channel';
    protected $fillable = [
        'from_id',
        'to_id',
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    public function rules()
    {
        return [
            'from_id' => 'required',
            'to_id' => 'required',
        ];
    }

    public function search($request)
    {
        $from_id = $request->get('from_id');
        $to_id = $request->get('to_id');
        $aWhere = [];
        if (!empty($from_id)) {
            $aWhere[] = ['from_id', 'LIKE', '%' . $from_id . '%'];
        }
        if (!empty($to_id)) {
            $aWhere[] = ['to_id', '=', $to_id];
        }
        $data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }
}
