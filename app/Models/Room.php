<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Models\RoomAssignment;
use App\Models\Category;


class Room extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'total_space',
        'floor',
        'number_of_rooms',
        'room_no',
        'attached_bathroom',
        'price',
        'description',
        'image',
        'status'
    ];

     public function getDescriptionPreviewAttribute()
    {
        return Str::limit($this->description, 50);
    }

     public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function assignments()
    {
        return $this->hasMany(RoomAssignment::class);
    }
// public function getAvailableBedsAttribute()
// {
//     return $this->capacity - $this->occupied;
// }

// public function getStatusAttribute()
// {
//     if ($this->is_locked) {
//         return 'Locked';
//     }

//     if ($this->occupied >= $this->capacity) {
//         return 'Full';
//     }

//     if ($this->occupied > 0) {
//         return 'Allotted';
//     }

//     return 'Available';
// }
}

    //    'room_no',
    //     'capacity',
    //     'category',
    //     'fee_per_bed'