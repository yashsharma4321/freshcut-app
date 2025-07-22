<?php

namespace App\Http\Controllers\Offer\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offer;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class OfferApiController extends Controller
{
    // Show all offers
   public function offer()
{
    $offers = Offer::latest()->get();
    // return $offers;
    return view('freshcut.offer', compact('offers'));
}


    // Store new offer
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:Flat,Percentage,Buy 1 Get 1,Free Shipping',
            'target'      => 'nullable|string|max:255',
            
            'discount'    => 'nullable|string|max:50',

            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $typeMap = [
            'Flat' => 'flat',
            'Percentage' => 'percentage',
            'Buy 1 Get 1' => 'buy_one_get_one',
            'Free Shipping' => 'free_shipping',
        ];

        $offer = Offer::create([
            'title' => $request->title,
            'code' => strtoupper(Str::random(6)),
            'type' => $typeMap[$request->type],
            'product_name' => $request->target,
            'amount' => preg_replace('/[^0-9.]/', '', $request->discount),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'inactive',
        ]);

        return response()->json([
            'success' => true,
            'data' => $offer,
        ]);
    }

    // Show single offer
    public function show($id)
    {
        $offer = Offer::find($id);

        if (!$offer) {
            return response()->json(['message' => 'Offer not found'], 404);
        }

        return response()->json($offer);
    }

    // Update an offer
    public function update(Request $request, $id)
    {
        $offer = Offer::find($id);

        if (!$offer) {
            return response()->json(['message' => 'Offer not found'], 404);
        }

        $offer->update($request->only([
            'title', 'type', 'amount', 'start_date', 'end_date', 'status'
        ]));

        return response()->json(['message' => 'Offer updated successfully']);
    }



    public function toggleStatus($id)
{
    $offer = Offer::findOrFail($id);
    $offer->status = $offer->status === 'active' ? 'inactive' : 'active';
    $offer->save();

    return response()->json(['message' => 'Status updated', 'status' => $offer->status]);
}

    // Delete an offer
    public function destroy($id)
    {
        $offer = Offer::find($id);

        if (!$offer) {
            return response()->json(['message' => 'Offer not found'], 404);
        }

        $offer->delete();

        return response()->json(['message' => 'Offer deleted successfully']);
    }
}
