<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item; 
use App\Models\TenantBaseModel;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller; 

class ItemController extends Controller
{
    /**
     * Show all items (Inventory List).
     */
    public function index()
    {
        if (!TenantBaseModel::setTenantConnection()) {
            return redirect('/dashboard')->with('error', '🚫 Please select a shop to view items.');
        }

        try {
            $items = Item::orderByDesc('id')->get();
            return view('items.index', compact('items')); 
        } catch (\Exception $e) {
             Log::error("Item Index Error: " . $e->getMessage());
             return redirect('/dashboard')->with('error', '⚠️ Could not load item list. DB error.');
        }
    }

    /**
     * Show the form for creating a new item (Add Item).
     */
    public function create()
    {
        return view('items.create');
    }

    /**
     * Store a newly created item (Add Item logic).
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unit_price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', '🚫 No shop selected or connection failed.');
        }

        try {
            Item::create([
                'name' => $request->name,
                'description' => $request->description,
                'unit_price' => $request->unit_price,
                'stock_quantity' => $request->stock_quantity,
            ]);

            return redirect()->route('items.index')->with('success', '✅ Item added successfully!');
        } catch (\Exception $e) {
            Log::error("Item Store Error: " . $e->getMessage());
            return back()->with('error', '⚠️ Error adding item: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing/updating an item (Update/Restock Form).
     */
    public function edit($id)
    {
        if (!TenantBaseModel::setTenantConnection()) {
            return back()->with('error', '🚫 No shop selected or connection failed.');
        }
        
        $item = Item::find($id);

        if (!$item) {
            return back()->with('error', '❌ Item not found.');
        }

        return view('items.edit', compact('item'));
    }


    /**
     * Update the specified item or add stock.
     */
    public function update(Request $request, $id)
    {
        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', '🚫 No shop selected or connection failed.');
        }
        
        try {
            if ($request->has('action_type') && $request->action_type == 'add_stock') {
                $request->validate(['add_quantity' => 'required|integer|min:1']);
                
                Item::where('id', $id)->increment('stock_quantity', $request->add_quantity);
                return back()->with('success', '✅ Stock updated successfully!');
                
            } else {
                $request->validate([
                    'name' => 'required|string|max:255',
                    'unit_price' => 'required|numeric|min:0',
                    'description' => 'nullable|string',
                ]);

                Item::where('id', $id)->update([
                    'name' => $request->name,
                    'description' => $request->description,
                    'unit_price' => $request->unit_price,
                ]);
                return back()->with('success', '✅ Item details updated successfully!');
            }
        } catch (\Exception $e) {
            Log::error("Item Update Error: " . $e->getMessage());
            return back()->with('error', '⚠️ Error updating item: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy($id)
    {
        if (!TenantBaseModel::setTenantConnection()) {
             return back()->with('error', '🚫 No shop selected or connection failed.');
        }

        try {
            Item::where('id', $id)->delete();
            return redirect()->route('items.index')->with('success', '✅ Item deleted successfully!');
        } catch (\Exception $e) {
            Log::error("Item Delete Error: " . $e->getMessage());
            return back()->with('error', '⚠️ Error deleting item: ' . $e->getMessage());
        }
    }
}