<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    public function purchases()
    {
        return $this->hasMany(\App\Models\Subscription::class, 'course_name', 'course_name');
    }

    protected $fillable = [
        'course_name',
        'author_name',
        'category_id',
        'video_path',
        'course_description',
        'author_description',
        'price',
    ];
}
