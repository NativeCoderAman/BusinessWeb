<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Support\Facades\Storage;


class RoomController extends Controller
{
    //

    public function index()
    {
        $rooms = Room::all();

        return response()->json([
            'status' => true,
            'message' => 'All Rooms Fetched Successfully',
            'data' => $rooms
        ]);
    }

    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'status' => false,
                'message' => 'Room Not Found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Room Details Fetched Successfully',
            'data' => $room
        ]);
    }



    public function update(Request $request, $id)
    {


        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'status' => false,
                'message' => 'Room not found'
            ], 404);
        }

    
          $request->validate([
        'room_number' => 'nullable|string|max:50',
        'room_type' => 'nullable|string',
        'total_beds' => 'nullable|integer|min:1',
        'booked_beds' => 'nullable|integer|min:0',
        'monthly_rent' => 'nullable|numeric',
        'annual_rent' => 'nullable|numeric',
        'food_charge_monthly' => 'nullable|numeric',
        'per_day_bed_charge' => 'nullable|numeric',
        'description' => 'nullable|string',
        'amenities' => 'nullable|array',
        'amenities.*' => 'string',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png'
    ]);



$images = $room->images ?? [];

if ($request->hasFile('images')) {
    foreach ($request->file('images') as $file) {
         $path = $file->store('room', 'public'); 

         $imageName = pathinfo($path, PATHINFO_BASENAME);

         $images[] = $imageName;
    }
}


     $room->update([
        'room_number' => $request->room_number ?? $room->room_number,
        'room_type' => $request->room_type ?? $room->room_type,
        'total_beds' => $request->total_beds ?? $room->total_beds,
        'booked_beds' => $request->booked_beds ?? $room->booked_beds,
        'monthly_rent' => $request->monthly_rent ?? $room->monthly_rent,
        'annual_rent' => $request->annual_rent ?? $room->annual_rent,
        'food_charge_monthly' => $request->food_charge_monthly ?? $room->food_charge_monthly,
        'per_day_bed_charge' => $request->per_day_bed_charge ?? $room->per_day_bed_charge,
        'description' => $request->description ?? $room->description,
        'amenities' => $request->amenities ?? $room->amenities,
        'images' => $images
    ]);


        return response()->json([
            'status' => true,
            'message' => 'Room updated successfully',
            'data' => $room
        ]);
    }


public function getRoomsByProperty($propertyId)
{
    $rooms = Room::where('property_id', $propertyId)->get();

    if ($rooms->isEmpty()) {
        return response()->json([
            'status' => false,
            'message' => 'No rooms found for this property',
        ], 404);
    }

    return response()->json([
        'status' => true,
        'message' => 'Rooms fetched successfully',
        'data' => $rooms
    ]);
}




public function store(Request $request)
{
    // 1. Validation Rules - Same as aapne di hain
    $request->validate([
        'property_id' => 'required|exists:properties,id',    // Property id zaroori hoga aur existing hona chahiye
        'room_number' => 'nullable|string|max:50',
        'room_type' => 'nullable|string',
        'total_beds' => 'nullable|integer|min:1',
        'booked_beds' => 'nullable|integer|min:0',
        'monthly_rent' => 'nullable|numeric',
        'annual_rent' => 'nullable|numeric',
        'food_charge_monthly' => 'nullable|numeric',
        'per_day_bed_charge' => 'nullable|numeric',
        'description' => 'nullable|string',
        'amenities' => 'nullable|array',
        'amenities.*' => 'string',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png',
    ]);

    // 2. Images ko store karna (agar aaye ho)
    $images = [];
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('room', 'public'); // storage/app/public/room folder mein store hoga
            $imageName = pathinfo($path, PATHINFO_BASENAME);
            $images[] = $imageName;
        }
    }

    // 3. Room model create kar rahe hain
    $room = Room::create([
        'property_id' => $request->property_id,
        'room_number' => $request->room_number,
        'room_type' => $request->room_type,
        'total_beds' => $request->total_beds,
        'booked_beds' => $request->booked_beds,
        'monthly_rent' => $request->monthly_rent,
        'annual_rent' => $request->annual_rent,
        'food_charge_monthly' => $request->food_charge_monthly,
        'per_day_bed_charge' => $request->per_day_bed_charge,
        'description' => $request->description,
        'amenities' => $request->amenities,
        'images' => $images,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Room created successfully',
        'data' => $room
    ], 201);
}





}
