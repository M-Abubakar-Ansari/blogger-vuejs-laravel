<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountModel extends Model
{
    protected $table = 'accounts';
    protected $fillable = ['name', 'mail', 'pname', 'password'];
    protected $hidden = ['password'];
}
