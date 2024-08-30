<?php

namespace App\Models\Base;

use Illuminate\Database\Eloquent\Model;

abstract class ErrorLogBase extends Model
{
    protected $table = 'error_log';
    protected $fillable = [
        'project',
        'file',
        'line',
        'error',
        'error_type',
    ];

    protected $hidden = [
        "created_at",
        "updated_at"
    ];

    public function rules()
    {
        return [
            'project' => 'required|max:9',
            'file' => 'max:255',
            'line' => 'max:255',
            'error' => 'required',
            'error_type' => 'required|max:255',
        ];
    }

    public function search($request)
    {
        $project = $request->get('project');
        $file = $request->get('file');
        $line = $request->get('line');
        $aWhere = [];
        if (!empty($project)) {
            $aWhere[] = ['project', 'LIKE', '%' . $project . '%'];
        }
        if (!empty($file)) {
            $aWhere[] = ['file', '=', $file];
        }
        if (!empty($line)) {
            $aWhere[] = ['line', '=', $line];
        }
        $data = self::where($aWhere)->orderBy('id', 'desc')->paginate(config('global.page_limit'));
        return $data;
    }
}
