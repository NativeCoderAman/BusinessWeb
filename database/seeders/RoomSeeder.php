<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */



    public function run(): void
    {

        Room::truncate();


        Room::create([
            'property_id' => 1,
            'room_number' => '101',
            'room_type' => 'Single',
            'total_beds' => 1,
            'booked_beds' => 0,
            'images' => [
                '7y8VTmf1at7Pg8FeEzhChLCN8EppE8KC5vi9YxwP.jpg',
                'Jgt2fPCAWIB3gDGPWxZeGcEzBcekXr711GA8Mjle.jpg',
                
            ],
            'monthly_rent' => 5000.00,
            'annual_rent' => 55000.00,
            'food_charge_monthly' => 1500.00,
            'per_day_bed_charge' => 200.00,
            'description' => 'Spacious single room with attached washroom',
            'amenities' => ["AC", "Wi-Fi", "Power Backup", "Study Table"],
        ]);

        Room::create([
            'property_id' => 2,
            'room_number' => '102',
            'room_type' => 'Double',
            'total_beds' => 2,
            'booked_beds' => 1,
            'images' => [
                 '7y8VTmf1at7Pg8FeEzhChLCN8EppE8KC5vi9YxwP.jpg',
                'Jgt2fPCAWIB3gDGPWxZeGcEzBcekXr711GA8Mjle.jpg',
            ],
            'monthly_rent' => 8000.00,
            'annual_rent' => 88000.00,
            'food_charge_monthly' => 2000.00,
            'per_day_bed_charge' => 300.00,
            'description' => 'Double sharing room with balcony',
            'amenities' => ["Fan", "Wi-Fi", "CCTV", "Shared Kitchen"],
        ]);


         Room::create([
            'property_id' => 3,
            'room_number' => '102',
            'room_type' => 'Double',
            'total_beds' => 2,
            'booked_beds' => 1,
            'images' => [
                 '7y8VTmf1at7Pg8FeEzhChLCN8EppE8KC5vi9YxwP.jpg',
                'Jgt2fPCAWIB3gDGPWxZeGcEzBcekXr711GA8Mjle.jpg',
            ],
            'monthly_rent' => 8000.00,
            'annual_rent' => 88000.00,
            'food_charge_monthly' => 2000.00,
            'per_day_bed_charge' => 300.00,
            'description' => 'Double sharing room with balcony',
            'amenities' => ["Fan", "Wi-Fi", "CCTV", "Shared Kitchen"],
        ]);


         Room::create([
            'property_id' => 4,
            'room_number' => '103',
            'room_type' => 'Double',
            'total_beds' => 2,
            'booked_beds' => 1,
            'images' => [
                 '7y8VTmf1at7Pg8FeEzhChLCN8EppE8KC5vi9YxwP.jpg',
                'Jgt2fPCAWIB3gDGPWxZeGcEzBcekXr711GA8Mjle.jpg',
            ],
            'monthly_rent' => 8000.00,
            'annual_rent' => 88000.00,
            'food_charge_monthly' => 2000.00,
            'per_day_bed_charge' => 300.00,
            'description' => 'Double sharing room with balcony',
            'amenities' => ["Fan", "Wi-Fi", "CCTV", "Shared Kitchen"],
        ]);


    }
}
