<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavouriteModel extends Model
{
    protected $table = 'users_favourite';
    protected $fillable = ['user_id', 'blog_id'];
}
