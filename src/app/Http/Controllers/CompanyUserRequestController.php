<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use App\Models\CompanyUser;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;

class CompanyUserRequestController extends Controller
{
    /**
     * Show all requests for companies the user owns/admins
     */
    public function index()
    {
        $userId = Auth::id();

        // Fetch companies where current user is admin/owner
        $ownedCompanyIds = Company::where('user_id', $userId)->pluck('id');

        // Fetch requests for these companies only
        $requests = DB::table('company_user')
            ->join('users', 'company_user.user_id', '=', 'users.id')
            ->join('companies', 'company_user.company_id', '=', 'companies.id')
            ->select(
                'company_user.*',
                'users.name as user_name',
                'users.email as user_email',
                'companies.name as company_name'
            )
            ->whereIn('company_user.company_id', $ownedCompanyIds)
            ->orderBy('company_user.id', 'asc')
            ->get();

        return view('company-user-requests.index', compact('requests'));
    }

    /**
     * Approve a user request
     */
    public function approve($id)
    {
        $request = CompanyUser::findOrFail($id);
        $company = Company::find($request->company_id);

        if ($company->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not authorized to approve this request.');
        }

        $request->update(['status' => 'approved']);

        // Set tenant DB dynamically
        $tenantDatabaseName = $company->db_name;
        Config::set('database.connections.tenant.database', $tenantDatabaseName);
        DB::purge('tenant');
        DB::reconnect('tenant');
        session(['tenant_database' => $tenantDatabaseName]);

        return redirect()->back()->with('success', 'Request approved successfully!');
    }

    /**
     * Reject a user request
     */
    public function reject($id)
    {
        $request = CompanyUser::findOrFail($id);
        $company = Company::find($request->company_id);

        if ($company->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not authorized to reject this request.');
        }

        $request->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Request rejected successfully!');
    }

    /**
     * Set status back to pending
     */
    public function setPending($id)
    {
        $request = CompanyUser::findOrFail($id);
        $company = Company::find($request->company_id);

        if ($company->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not authorized to update this request.');
        }

        $request->update(['status' => 'pending']);

        return redirect()->back()->with('success', 'Request set to pending.');
    }
}
