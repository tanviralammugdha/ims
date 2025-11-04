<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;

class CompanyUserController extends Controller
{
    // 📨 user join request পাঠাবে
    public function sendJoinRequest($shopId)
    {
        $shop = Shop::findOrFail($shopId);
        $user = Auth::user();

        $shop->requests()->attach($user->id, ['status' => 'pending']);

        return back()->with('success', 'Join request sent!');
    }

    // ✅ admin accept করবে
    public function acceptRequest($requestId)
    {
        $request = \DB::table('company_user')->where('id', $requestId)->first();

        if (!$request) {
            return back()->with('error', 'Request not found!');
        }

        $shop = Shop::find($request->shop_id);
        $user = User::find($request->user_id);

        // update pivot status
        \DB::table('company_user')->where('id', $requestId)->update(['status' => 'accepted']);

        // user কে shop assign করে দাও
        $user->shop_id = $shop->id;
        $user->save();

        // ✅ এখন tenant database connect করো
        setTenantDatabase($shop->database_name);

        // উদাহরণস্বরূপ: user accept হলে tenant DB তে welcome record insert
        \DB::connection('tenant')->table('logs')->insert([
            'message' => "User {$user->name} joined shop {$shop->name}",
            'created_at' => now(),
        ]);

        return back()->with('success', 'Request accepted and tenant switched!');
    }
}
