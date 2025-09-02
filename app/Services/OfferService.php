<?php

namespace App\Services;

use App\Models\Offer;
use Illuminate\Support\Facades\Validator;

class OfferService {
    public function createOffer($data){
        
        $validator = Validator::make($data, [
            'offertitle' => 'required|string|min:3',
            'discount_type' => 'required|in:percentage,flat',
            'discount' => 'required|numeric|min:0.01',
            'fromDate' => 'required|date',
            'toDate' => 'required|date|after_or_equal:fromDate',
            'description' => 'required|string|max:150',
            'terms' => 'required|string',
            'Live'=>'boolean'
        ]);

        if ($validator->fails()) {
            return ['errors' => $validator->errors()];
        }

         return Offer::create($data);
    }
}
