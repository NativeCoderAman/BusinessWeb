<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
{
    //
    use HasFactory;

    


    protected $fillable = [
        'property_name',
        'property_type',
        'address',
        'contact',
        'alternative_contact',
        'description',
        'images',
        'amenities',
        'total_rooms',
        'occupied_rooms'
    ];

    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',
    ];
}
