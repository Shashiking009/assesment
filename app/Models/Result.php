<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['attempt_id', 'total_marks', 'obtained_marks', 'percentage', 'published_at'];

    protected $casts = ['published_at' => 'datetime'];
}
