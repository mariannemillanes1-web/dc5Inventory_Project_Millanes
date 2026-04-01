<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
{
    return Inertia::render('Inventories/Index', [
        'inventories' => Inventory::all()
    ]);
}

    public function create()
    {
        $products = Product::doesntHave('inventory')->with('supplier')->get();
        return Inertia::render('Inventories/Create', [
            'products' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'         => 'required|exists:products,id|unique:inventories,product_id',
            'quantity'           => 'required|integer|min:0',
            'reorder_level'      => 'required|integer|min:0',
            'warehouse_location' => 'nullable|string|max:255',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory created successfully.');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load('product.supplier');
        return Inertia::render('Inventories/Show', [
            'inventory' => $inventory,
        ]);
    }

    public function edit(Inventory $inventory)
    {
        $inventory->load('product.supplier');
        return Inertia::render('Inventories/Edit', [
            'inventory' => $inventory,
        ]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity'           => 'required|integer|min:0',
            'reorder_level'      => 'required|integer|min:0',
            'warehouse_location' => 'nullable|string|max:255',
        ]);

        $inventory->update($validated);

        return redirect()->route('inventories.index')
            ->with('success', 'Inventory updated successfully.');
    }

    public function destroy(Inventory $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventories.index')
            ->with('success', 'Inventory deleted successfully.');
    }
}
