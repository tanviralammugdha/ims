<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Item; 
use App\Models\Sale; 
use App\Models\TenantBaseModel; // Import the Base Model
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    
    // 🗑️ The private connectToTenantDatabase() method is now REMOVED
    // as the logic is handled by TenantBaseModel::booted() and the Trait.

    /**
     * Display the dashboard view with tenant-specific data.
     */
    public function index()
    {
        $userId = Auth::id();

        // Only retrieve shops that the user is approved for
        $companies = Company::whereHas('companyUsers', function($q) use ($userId) {
            $q->where('user_id', $userId)->where('status','approved');
        })->get();

        $shops = $companies;

        // Auto-select the first approved shop if none is selected
        if (!Session::has('selected_shop_id') && $companies->count() > 0) {
            $company = $companies->first();
            Session::put([
                'selected_shop_id' => $company->id,
                'selected_shop_name' => $company->name,
                'tenant_database' => $company->db_name,
            ]);
        }
        
        // Ensure the current selected shop (from session) is still approved.
        // If not, clear the session to prevent using "cached" unapproved data.
        if (Session::has('selected_shop_id')) {
            $selectedId = Session::get('selected_shop_id');
            $isStillApproved = Company::where('id', $selectedId)
                ->whereHas('companyUsers', function($q) use ($userId) {
                    $q->where('user_id', $userId)->where('status', 'approved');
                })->exists();

            if (!$isStillApproved) {
                Session::forget(['selected_shop_id', 'selected_shop_name', 'tenant_database']);
            }
        }
        
        
        $isConnected = TenantBaseModel::setTenantConnection(); 

        $items = collect();
        $sales = collect();

        if ($isConnected) {
            try {
                // The Item model now automatically connects to the correct tenant DB
                $items = Item::orderByDesc('id')->get();
                
                $sales = Sale::join('items', 'sales.item_id', '=', 'items.id')
                    ->select('sales.*', 'items.name as item_name')
                    ->orderByDesc('sales.id')
                    ->get();
            } catch (\Exception $e) {
                 // You might want to log the error instead of silently returning empty collections
                 \Log::error("Tenant DB access error: " . $e->getMessage());
                 $items = collect();
                 $sales = collect();
            }
        }

        return view('dashboard', compact('shops', 'companies', 'items', 'sales'));
    }

    /**
     * Add a new Item to the tenant database.
     */
    public function addItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', 'No shop selected or connection failed.');
        }

        try {
            Item::create([
                'name' => $request->name,
                'description' => $request->description,
                'unit_price' => $request->unit_price,
                'stock_quantity' => $request->stock_quantity,
            ]);

            return back()->with('success', 'Item added successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error adding item: ' . $e->getMessage());
        }
    }


    /**
     * Add stock quantity to an existing item.
     */
    public function addStock(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'add_quantity' => 'required|integer|min:1',
        ]);

        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', 'No shop selected or connection failed.');
        }

        try {
            Item::where('id', $request->item_id)
                ->increment('stock_quantity', $request->add_quantity);

            return back()->with('success', 'Stock updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error adding stock: ' . $e->getMessage());
        }
    }

    
    /**
     * Record a new sale and decrement item stock.
     */
    public function addSale(Request $request)
    {
        $request->validate([
            'item_id' => 'required|integer',
            'quantity_sold' => 'required|integer|min:1',
        ]);

        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', 'No shop selected or connection failed.');
        }

        try {
            $item = Item::find($request->item_id);
            if (!$item) return back()->with('error', 'Item not found.');

            if ($request->quantity_sold > $item->stock_quantity) {
                return back()->with('error', 'Cannot sell more than available stock (' . $item->stock_quantity . ').');
            }

            $total = $request->quantity_sold * $item->unit_price;

            Sale::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'quantity_sold' => $request->quantity_sold,
                'total_price' => $total,
            ]);

            $item->decrement('stock_quantity', $request->quantity_sold);

            return back()->with('success', 'Sale added successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error adding sale: ' . $e->getMessage());
        }
    }


    /**
     * Set the selected shop and tenant database in the session.
     * **MODIFIED: Clears session if the shop is not approved.**
     */
    public function selectShop(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $userId = Auth::id();

        // Check approval status
        $isApproved = $company->companyUsers()->where('user_id', $userId)->where('status', 'approved')->exists();

        if (!$isApproved) {
            // FIX: If the shop is not approved, clear the session data entirely.
            Session::forget(['selected_shop_id', 'selected_shop_name', 'tenant_database']);
            
            return response()->json(['success' => false, 'message' => 'Shop is not approved for your account.'], 403);
        }

        // If approved, update the session
        Session::put([
            'selected_shop_id' => $company->id,
            'selected_shop_name' => $company->name,
            'tenant_database' => $company->db_name,
        ]);

        TenantBaseModel::setTenantConnection(); 

        return response()->json(['success' => true]);
    }

    /**
     * Update an existing item's details.
     */
    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
        ]);

        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', 'No shop selected or connection failed.');
        }

        try {
            Item::where('id', $id)->update([
                'name' => $request->name,
                'description' => $request->description,
                'unit_price' => $request->unit_price,
            ]);

            return back()->with('success', 'Item updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating item: ' . $e->getMessage());
        }
    }

    /**
     * Delete an item from the tenant database.
     */
    public function deleteItem($id)
    {
        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', 'No shop selected or connection failed.');
        }

        try {
            Item::where('id', $id)->delete();

            return back()->with('success', 'Item deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting item: ' . $e->getMessage());
        }
    }
}