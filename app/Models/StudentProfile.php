<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id', 'roll_number', 'branch', 'section', 'guardian_name', 'guardian_mobile',
    ];
}
