<?php

namespace App\Models\Base;

use App\Models\City;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialBase extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'testimonials';


    protected $fillable = [
        'user_id',
        'content',
        'video_id',
        'status',
        'created_at',
        'updated_at',
    ];

    public function rules()
    {
        return [
            'user_type' => 'required',
            'content' => 'required',
            'status' => 'required',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
