<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['room_number', 'type', 'price', 'status', 'description', 'image'];

    public function tenant()
    {
        return $this->hasOne(Tenant::class)->where('is_active', true);
    }
    public function images()
    {
        return $this->hasMany(RoomImage::class);
    }
}