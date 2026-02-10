<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'status',
        'featured_room_id'
        ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

     public function featuredRoom()
    {
        return $this->belongsTo(Room::class, 'featured_room_id');
    }
}
