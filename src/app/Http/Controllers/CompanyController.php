<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use App\Models\Company;
use App\Models\CompanyRequest;
use Illuminate\Support\Facades\Auth;

class CompanyController extends Controller
{
    /**
     * Constructor: Apply auth middleware
     */
    public function __construct()
    {
        $this->middleware('auth'); // Only logged-in users can access
    }


    
    /**
     * Show all companies to user with join request option
     */
    public function userCompanies(Request $request)
    {
        $query = $request->input('query');

        // Search if query exists, else get all
        $companies = Company::when($query, function($q) use ($query) {
                return $q->where('name', 'like', "%$query%");
            })
            ->with('users') // load members
            ->paginate(10);

        return view('companies.user_list', compact('companies', 'query'));
    }

    /**
     * Send join request for a company
     */
    public function requestJoin($companyId)
    {
        $user = Auth::user();
        $company = Company::findOrFail($companyId);

        // Check if user already sent request or is member
        if($company->users->contains($user->id)) {
            return back()->with('error', 'You already sent a request or are a member.');
        }

        // Attach user to pivot with pending status
        $company->users()->attach($user->id, ['status' => 'pending']);

        return back()->with('success', 'Join request sent successfully!');
    }

    /**
     * Show all join requests for companies
     */
    public function requests()
    {
        $requests = DB::table('company_requests')
            ->join('users', 'company_requests.user_id', '=', 'users.id')
            ->join('companies', 'company_requests.company_id', '=', 'companies.id')
            ->select(
                'company_requests.id as request_id',
                'users.id as user_id',
                'users.name as user_name',
                'users.email as user_email',
                'companies.id as company_id',
                'companies.name as company_name',
                'company_requests.status',
                'company_requests.created_at'
            )
            ->where('company_requests.status', 'pending')
            ->orderBy('company_requests.created_at', 'desc')
            ->get();

        return view('companies.requests', compact('requests'));
    }

    /**
     * Approve a request and switch tenant DB
     */
    public function approveRequest($id)
    {
        $request = CompanyRequest::findOrFail($id);

        // Approve the request
        $request->status = 'approved';
        $request->save();

        // Tenant DB switch
        $company = $request->company;

        if ($company && $company->db_name) {
            Config::set('database.connections.tenant.database', $company->db_name);
            DB::purge('tenant');
            DB::reconnect('tenant');
        }

        // Add user to tenant DB pivot (company_user)
        $company->users()->attach($request->user_id, [
            'role' => 'member',
            'status' => 'active',
        ]);

        return redirect()->back()->with('success', 'User request approved and tenant DB connected.');
    }

    /**
     * Reject a request
     */
    public function rejectRequest($id)
    {
        $request = CompanyRequest::findOrFail($id);
        $request->status = 'rejected';
        $request->save();

        return redirect()->back()->with('success', 'User request rejected.');
    }

    /**
     * Search companies by name
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        $companies = Company::where('name', 'LIKE', "%{$query}%")->get();

        return view('companies.index', compact('companies'));
    }

    /**
     * List all companies
     */
    public function index()
    {
        $companies = Company::all();
        return view('companies.index', compact('companies'));
    }

    /**
     * Show form to create a new company
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store company in system DB & create tenant DB
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:companies,name',
            'location' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $dbName = 'shop_' . strtolower(str_replace(' ', '_', $request->name)) . '_db';
        $userId = Auth::id();

        $company = Company::create([
            'name' => $request->name,
            'location' => $request->location,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'user_id' => $userId,
            'db_name' => $dbName,
        ]);

        // Create tenant database dynamically
        DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Run migrations for tenant DB
        $this->runTenantMigrations($dbName);

        return redirect()->route('companies.userList')->with('success', 'Company & Tenant DB created successfully!');
    }

    /**
     * Helper function: Run migrations on tenant DB
     */
    private function runTenantMigrations($dbName)
    {
        config(['database.connections.tenant' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => $dbName,
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
        ]]);

        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
    }
}
