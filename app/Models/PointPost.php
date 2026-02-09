<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;

class PointPost extends Model
{
    protected $table = 'point_post';

    protected $fillable = [
        'post_id',
        'point',
        'content'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
