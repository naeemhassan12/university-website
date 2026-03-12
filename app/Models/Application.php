<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'full_name',
        'father_name',
        'cnic',
        'dob',
        'email',
        'phone',
        'qualification',
        'board',
        'passing_year',
        'total_marks',
        'obtained_marks',
        'department',
        'program',
        'status',
    ];
}
