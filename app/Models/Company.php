<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'website_url',
        'logo',
    ];

    // Relationship: Company belongs to a User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
