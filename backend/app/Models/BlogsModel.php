<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogsModel extends Model
{
    protected $table = 'blogs';
    protected $fillable = [
        'author','title','blog_text',
        'readings','likes','catagory',
        'status','description'
    ];
}
