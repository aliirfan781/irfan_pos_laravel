<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\StockEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->get();

        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        return view('sales.create', [
            'customers' => Customer::all(),
            'categories' => Category::with('products')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:50',
            'reference' => 'nullable|string|max:255',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($validated, $request) {

            // 1️⃣ Calculate due
            $dueAmount = $validated['total_amount'] - $validated['paid_amount'];

            // 2️⃣ Create Sale
            $sale = Sale::create([
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => auth()->id(),
                'invoice_no' => 'INV-'.time(),
                'sale_date' => now()->toDateString(),
                'sub_total' => $validated['total_amount'],
                'discount' => 0,
                'total_amount' => $validated['total_amount'],
                'paid_amount' => 0,
                'due_amount' => $dueAmount,
            ]);

            // 3️⃣ Create sale items + deduct stock (FIFO)
            foreach ($request->items as $item) {

                // create sale item
                $sale->saleItems()->create([
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);

                // FIFO stock deduction
                $qtyToSell = $item['quantity'];

                $stockEntries = StockEntry::where('product_id', $item['product_id'])
                    ->where('remaining_quantity', '>', 0)
                    ->orderBy('entry_date')
                    ->lockForUpdate()
                    ->get();

                foreach ($stockEntries as $entry) {
                    if ($qtyToSell <= 0) {
                        break;
                    }

                    $deduct = min($entry->remaining_quantity, $qtyToSell);

                    $entry->decrement('remaining_quantity', $deduct);
                    $entry->product->decrement('current_stock', $deduct);

                    $qtyToSell -= $deduct;
                }

                if ($qtyToSell > 0) {
                    throw new \Exception('Insufficient stock for product ID: '.$item['product_id']);
                }
            }

            // 4️⃣ Auto-create payment (if paid)
            if ($validated['paid_amount'] > 0) {
                Payment::create([
                    'sale_id' => $sale->id,
                    'customer_id' => $sale->customer_id,
                    'amount' => $validated['paid_amount'],
                    'method' => $validated['payment_method'] ?? 'cash',
                    'reference' => $validated['reference'] ?? 'Invoice #'.$sale->id,
                ]);
            }

            // 5️⃣ Redirect AFTER transaction success
            return redirect()
                ->route('sales.show', $sale->id)
                ->with('success', 'Sale completed successfully.');
        });
    }

    public function show(Sale $sale)
    {
        $sale->load(['saleItems.product', 'customer', 'payments', 'user']);

        return view('sales.show', compact('sale'));
    }

    public function edit(Sale $sale)
    {
        abort(403);
    }

    public function update(Request $request, Sale $sale)
    {
        abort(403);
    }
}
