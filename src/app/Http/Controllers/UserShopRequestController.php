<?php

namespace App\Http\Controllers;

use App\Models\Shop; // Import the Shop model
use Illuminate\Http\Request;
use App\Models\UserShopRequest;
use Illuminate\Support\Facades\Auth;

class UserShopRequestController extends Controller
{
    // Shops দেখানো
    public function index() {
        // Fetch all shops
        $shops = Shop::all();

        // Debug the data
        if ($shops->isEmpty()) {
            dd('No shops found in the database.');
        }

        // Use pluck() to get specific data
        $shopNames = $shops->pluck('name');
        $user_requests = Auth::user()->shopRequests->pluck('shop_id')->toArray();

        return view('user.shops', compact('shopNames', 'user_requests'));
    }

    // Request পাঠানো
    public function sendRequest(Request $request) {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
        ]);

        UserShopRequest::create([
            'user_id' => Auth::id(),
            'shop_id' => $request->shop_id,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Shop এ request পাঠানো হয়েছে।');
    }
}
