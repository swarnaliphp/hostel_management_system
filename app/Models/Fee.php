<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
     protected $fillable = [
        'student_id',
        'amount',
        'status',
        'is_payable',
        'fee_month',
        'paid_at'
    ];

    protected $casts = [
        'fee_month' => 'date',
        'paid_at'   => 'datetime',
        'is_payable'=> 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
