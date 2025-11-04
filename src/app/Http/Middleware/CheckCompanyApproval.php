<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckCompanyApproval
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/login');
        }

        $joinRequest = DB::table('company_user')
            ->where('user_id', $user->id)
            ->first();

        if (!$joinRequest) {
            return redirect('/companies')->with('warning', 'Please join a company first.');
        }

        if ($joinRequest->status !== 'approved') {
            if (!$request->is('companies*')) {
                return redirect('/companies')->with('warning', 'Your company join request is not approved yet.');
            }
        }

        return $next($request);
    }
}
