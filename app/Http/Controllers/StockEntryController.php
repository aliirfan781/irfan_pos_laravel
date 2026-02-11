<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockEntry;
use Illuminate\Http\Request;

class StockEntryController extends Controller
{
    public function index()
    {
        $entries = StockEntry::with('product.category')->latest()->paginate(10);

        return view('stock.index', compact('entries'));
    }

    public function create()
    {
        $categories = Category::with('products')->where('status', 1)->get();

        return view('stock.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_added' => 'required|integer|min:1',
            'cost_price' => 'required|numeric|min:0',
            'reference' => 'nullable|string|max:255',
            'entry_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        StockEntry::create([
            'product_id' => $validated['product_id'],
            'quantity_added' => $validated['quantity_added'],
            'remaining_quantity' => $validated['quantity_added'], // IMPORTANT
            'cost_price' => $validated['cost_price'],
            'reference' => $validated['reference'] ?? null,
            'entry_date' => $validated['entry_date'],
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('stock.index')
            ->with('success', 'Stock added successfully');
    }

    public function edit(StockEntry $stock)
    {
        $products = Product::orderBy('name')->get();

        return view('stock.edit', compact('stock', 'products'));
    }

    public function update(Request $request, StockEntry $stock)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_added' => 'required|integer|min:1',
        ]);

        $stock->update($request->all());

        return redirect()->route('stock.index')
            ->with('success', 'Stock entry updated successfully.');
    }

    public function destroy(StockEntry $stock)
    {
        $stock->delete();

        return redirect()->route('stock.index')
            ->with('success', 'Stock entry deleted successfully.');
    }
}
