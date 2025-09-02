<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    //

public function index(Request $request)
    {
        $query = Subscription::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('transaction_id', 'like', '%' . $request->search . '%');
        }

        $subscriptions = $query->get();

        return response()->json([
            'message' => 'Subscriptions fetched successfully',
            'data' => $subscriptions
        ], 200);
    }

}
