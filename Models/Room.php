<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'user_id',
        'room_number',
        'type',
        'capacity',
        'monthly_rent',
        'unique_id',
    ];

    public function assignment()
    {
        return $this->hasOne(RoomAssignment::class);
    }

    public function assignments()
    {
        return $this->hasMany(RoomAssignment::class);
    }
}