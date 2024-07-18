<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

abstract class CmsBase extends Model
{
    protected $table = 'cms';
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = [
        'page_title',
        'slug',
        'page_content',
        'device',
        'image',
        'page_name'
    ];

    public function rules()
    {
        return [
            'page_title' => 'required',            
            'page_content' => 'required',
            'device' => 'required',
            'page_name'=>'required'
        ];
    }
}
