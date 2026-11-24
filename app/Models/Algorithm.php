<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Algorithm extends Model
{
    protected $fillable = ['slug', 'name', 'category', 'description', 'time_complexity', 'space_complexity'];
}
