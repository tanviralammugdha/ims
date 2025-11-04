<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale; 
use App\Models\Item;
use App\Models\TenantBaseModel;
use Illuminate\Support\Facades\DB; // ⭐️ সমাধান: এটিই সঠিক DB ফ্যাসাড ইমপোর্ট
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // লগিং এর জন্য

class SaleController extends Controller
{
    /**
     * Show all sales history (All Sales List).
     */
    public function index()
    {
        if (!TenantBaseModel::setTenantConnection()) {
            return redirect('/dashboard')->with('error', '🚫 Please select a shop to view sales.');
        }

        try {
             $sales = Sale::join('items', 'sales.item_id', '=', 'items.id')
                ->select('sales.*', 'items.name as item_name', 'items.unit_price')
                ->orderByDesc('sales.id')
                ->get();

            return view('sales.index', compact('sales')); 
        } catch (\Exception $e) {
            Log::error("Sale Index Error: " . $e->getMessage());
            return redirect('/dashboard')->with('error', '⚠️ Could not load sales list. DB error.');
        }
    }

    /**
     * Show the form for creating a new sale (Add Sale).
     */
    public function create()
    {
        if (!TenantBaseModel::setTenantConnection()) {
            return redirect('/dashboard')->with('error', '🚫 Please select a shop to record a sale.');
        }
        
        $items = Item::select('id', 'name', 'unit_price', 'stock_quantity')->get();

        return view('sales.create', compact('items')); 
    }

    /**
     * Store a newly created sale in storage (Record Sale logic).
     */
    public function store(Request $request)
    {
        // 1. Validation
        $request->validate([
            'item_id' => 'required|integer',
            'quantity_sold' => 'required|integer|min:1',
        ]);

        // 2. Tenant Connection Check
        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', '🚫 No shop selected or connection failed.');
        }

        try {
            // 3. Transaction Start
            // DB::connection(config('database.default')) এখানে 'default' ব্যবহার করা হচ্ছে 
            // কারণ আপনার TenantBaseModel::setTenantConnection() টেন্যান্ট কানেকশন সেট করলেও,
            // ট্রানজ্যাকশন শুরু করার জন্য কখনো কখনো স্পষ্টভাবে ডিফল্ট বা টেন্যান্ট কানেকশন উল্লেখ করতে হয়।
            // যদিও টেন্যান্ট কানেকশন সেট করা আছে, সেফটির জন্য আমরা DB ফ্যাসাড ব্যবহার করছি।
            DB::beginTransaction(); 
            
            // 4. Find Item (will use tenant connection via TenantBaseModel)
            $item = Item::find($request->item_id);
            if (!$item) {
                DB::rollBack();
                return back()->with('error', '❌ Item not found.');
            }

            // 5. Stock Check
            if ($request->quantity_sold > $item->stock_quantity) {
                DB::rollBack();
                return back()->with('error', '❌ Cannot sell more than available stock (' . $item->stock_quantity . ').');
            }

            $total = $request->quantity_sold * $item->unit_price;

            // 6. Create Sale Record (will use tenant connection)
            Sale::create([
                'item_id' => $item->id,
                'user_id' => Auth::id(),
                'quantity_sold' => $request->quantity_sold,
                'total_price' => $total,
            ]);

            // 7. Decrement Stock (will use tenant connection)
            $item->decrement('stock_quantity', $request->quantity_sold);

            // 8. Transaction Commit
            DB::commit();

            return redirect()->route('sales.index')->with('success', '✅ Sale added successfully! Stock updated.');
            
        } catch (\Exception $e) {
            // 9. Rollback on failure
            DB::rollBack();
            Log::error("Sale Store Fatal Error: " . $e->getMessage());
            return back()->with('error', '⚠️ Error adding sale: ' . $e->getMessage());
        }
    }
}