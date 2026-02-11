<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // List all payments
    public function index()
    {
        $payments = Payment::with(['customer', 'sale'])
            ->latest()
            ->get();

        return view('payments.index', compact('payments'));
    }

    // Show create payment form
    public function create(Request $request)
    {
        $customers = Customer::all();

        $sale = null;
        if ($request->sale_id) {
            $sale = Sale::findOrFail($request->sale_id);
        }

        return view('payments.create', compact('customers', 'sale'));
    }

    // Store payment
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'amount' => 'required|integer|min:1',
            'method' => 'required',
            'reference' => 'nullable|string',
        ]);

        Payment::create($validated);

        return redirect()
            ->route('payments.index')
            ->with('success', 'Payment received successfully');
    }

    // Show single payment
    public function show(Payment $payment)
    {
        return view('payments.show', compact('payment'));
    }
}
