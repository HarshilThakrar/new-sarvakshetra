<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories'; // Make sure this matches your DB table
    protected $fillable = [
        'name',
        'user_id',
        'status',
        'title',
        'description',
        'url',
        'show_home',
        'position_order',
        'image',
        'thumbnail',
        'parent_id',
        'lms_id',
        'total_courses',
        'total_quizzes',
        'color',
    ];
}
