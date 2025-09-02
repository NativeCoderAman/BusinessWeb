<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'room_number',
        'room_type',
        'total_beds',
        'booked_beds',
        'images',
        'monthly_rent',
        'annual_rent',
        'food_charge_monthly',
        'per_day_bed_charge',
        'description',
        'amenities'
    ];

    protected $casts = [
        'images' => 'array',
        'amenities' => 'array',
    ];

    
    public function getImagesAttribute($value)
{
     return json_decode($value, true) ?? [];
}



}
