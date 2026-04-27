<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price_per_night', 'capacity', 
        'amenities', 'images', 'meta_title', 'meta_description'
    ];

    protected $casts = [
        'amenities' => 'array',
        'images' => 'array',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
