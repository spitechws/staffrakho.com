<?php

namespace App\Models\Base;

use App\Custom\BaseModel;

abstract class NotificationBase extends BaseModel
{
    protected $table = 'notification';
    protected $fillable = [       
        'title',
        'category',
        'message',
        'read_status'
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    public function rules()
    {
        return [
            'title' => 'required',
            'category' => 'required',           
            'message' => 'required',
        ];
    }

    public function search($request)
    {
        $category = $request->get('category');
        $aWhere = [];       
        if (!empty($category)) {
            $aWhere[] = ['category', '=', $category];
        }        
        $data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }

}
