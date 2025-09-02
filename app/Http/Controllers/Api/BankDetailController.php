<?php


namespace App\Http\Controllers\Api;

use App\Models\BankDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BankDetailController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user_id;
        $bankDetails = BankDetail::where('user_id', $userId)->get();
        return response()->json($bankDetails);
    }

   

public function store(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'account_holder_name' => 'required|string',
        'account_number' => 'required|string',
        'bank_name' => 'required|string',
        'ifsc_code' => 'required|string',
        'branch_name' => 'required|string',
    ]);

    $bankDetail = BankDetail::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Bank details saved successfully',
        'data' => $bankDetail
    ]);
}





    public function update(Request $request, $id)
    {
        $bank = BankDetail::findOrFail($id);
        $bank->update($request->all());
        return response()->json($bank);
    }

    public function destroy($id)
    {
        $bank = BankDetail::findOrFail($id);
        $bank->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
