<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Http\Requests\StoreOfferRequest;
use App\Http\Requests\UpdateOfferRequest;
use App\Services\OfferService;
use Illuminate\Http\Request;


class OfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    protected $offerService;

    public function __construct(OfferService $offerService)
    {
        $this->offerService = $offerService;
    }

    public function index()
    {
        //
        return response()->json(\App\Models\Offer::all());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $result = $this->offerService->createOffer($request->all());

        if (isset($result['errors'])) {
            return response()->json($result['errors'], 422);
        }

        return response()->json($result, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Offer $offer)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Offer $offer)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOfferRequest $request, Offer $offer)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offer $offer)
    {
        //
        $offer->delete();
        return response()->json(['message' => 'Offer deleted successfully'], 200);
    }
}
