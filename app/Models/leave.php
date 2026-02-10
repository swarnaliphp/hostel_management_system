<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class leave extends Model
{
    protected $fillable = [
        'student_id',
        'from_date',
        'to_date',
        'reason',
        'status'
    ];
}
