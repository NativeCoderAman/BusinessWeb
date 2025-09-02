<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'property_name' => 'required|string|max:255',
            'address' => 'required|string',
            'contact' => 'required|digits:10',
            'alternative_contact' => 'required|digits:10',
            'description' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $propertyName = ucfirst(strtolower($request->property_name));
        $address = ucfirst(strtolower($request->address));

        $images = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('properties', 'public');
                $images[] = basename($path);  
            }
        }

        $property = Property::create([
            'property_name' => $propertyName,
            'property_type' => 'Hostel',
            'address' => $address,
            'contact' => $request->contact,
            'alternative_contact' => $request->alternative_contact,
            'description' => $request->description,
            'images' => $images,  
            'amenities' => [
                "Free Wi-Fi", "AC Room", "Meals", "CCTV",
                "Security", "Power Backup", "RO Drinking Water", "Cleaning"
            ],
            'total_rooms' => 25,
            'occupied_rooms' => 10,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Property created successfully',
            'data' => $property
        ]);
    }

    // public function update(Request $request, $id)
    // {
    //     $property = Property::find($id);

    //     if (!$property) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Property not found'
    //         ], 404);
    //     }

    //     $request->validate([
    //         'contact' => 'nullable|digits:10',
    //         'alternative_contact' => 'nullable|digits:10',
    //         'address' => 'nullable|string',
    //         'description' => 'nullable|string',
    //         'amenities' => 'nullable|array',
    //         'amenities.*' => 'string',
    //         'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    //     ]);

    //     $images = $property->images ?? [];

    //     if ($request->hasFile('images')) {
    //         foreach ($request->file('images') as $file) {
    //             $path = $file->store('properties', 'public');
    //             $images[] = basename($path); 
    //         }
    //     }

    //     $property->update([
    //         'contact' => $request->contact ?? $property->contact,
    //         'alternative_contact' => $request->alternative_contact ?? $property->alternative_contact,
    //         'address' => $request->address ? ucfirst(strtolower($request->address)) : $property->address,
    //         'description' => $request->description ?? $property->description,
    //         'amenities' => $request->amenities ?? $property->amenities,
    //         'images' => $images
    //     ]);

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Property updated successfully',
    //         'data' => $property
    //     ]);
    // }


    public function update(Request $request, $id)
{
    $property = Property::find($id);

    if (!$property) {
        return response()->json([
            'status' => false,
            'message' => 'Property not found'
        ], 404);
    }

    $request->validate([
        'contact' => 'nullable|digits:10',
        'alternative_contact' => 'nullable|digits:10',
        'address' => 'nullable|string',
        'description' => 'nullable|string',
        'amenities' => 'nullable|array',
        'amenities.*' => 'string',
        'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $images = $property->images ?? [];

    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $path = $file->store('properties', 'public');
            $images[] = basename($path);
        }
    }

    $property->update([
        'contact' => $request->contact ?? $property->contact,
        'alternative_contact' => $request->alternative_contact ?? $property->alternative_contact,
        'address' => $request->address ? ucfirst(strtolower($request->address)) : $property->address,
        'description' => $request->description ?? $property->description,
        'amenities' => $request->amenities ?? $property->amenities,
        'images' => $images,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Property updated successfully',
        'data' => $property
    ]);
}




    public function GetAllProperty()
    {
        $properties = Property::all();

        return response()->json([
            'status' => true,
            'message' => "All Property Get",
            'data' => $properties
        ]);
    }

    public function GetPropertyId($id)
    {
        $property = Property::find($id);

        if (!$property) {
            return response()->json([
                'status' => false,
                'message' => "Property not Found"
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => "Property Details Get Successfully",
            'data' => $property
        ]);
    }
}
