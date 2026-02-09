<?php

namespace App\Models;

use App\Models\PointPost;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'title',
        'url',
        'autors',
        'content',
        'summary',
        'source',
        'pub_date',
    ];

    public function keyPoints()
    {
        return $this->hasMany(PointPost::class);
    }

    protected $with = ['keyPoints'];
}
