<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Website;
use Illuminate\Support\Str;  

class WebsiteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('website/logos', 'public');
        }

        $slug = Str::slug($request->business_name) . '-' . Str::random(5);

        $website = Website::create([
            'business_name' => $request->business_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'logo' => $logoPath,
            'slug' => $slug,
        ]);

        return response()->json([
            "message" => "Website created successfully",
            "website_url" => url("/websites/{$website->slug}")
        ]);
    }
}
