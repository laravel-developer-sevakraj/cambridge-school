<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topper extends Model
{
    protected $table = 'topper_students';

    protected $fillable = [
        'name',
        'class',
        'session',
        'photo'
    ];
}
