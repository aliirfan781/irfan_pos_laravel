<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     * Supports optional ?filter=due to show only customers with due amounts.
     */
    public function index(Request $request)
    {
        $filter = $request->get('filter');

        if ($filter === 'due') {
            // load relations to allow accessors like ->due_amount (your model provides that)
            $customers = Customer::with(['sales', 'payments'])->get()->filter(function ($c) {
                return $c->due_amount > 0;
            });
        } else {
            $customers = Customer::with(['sales', 'payments'])->get();
        }

        return view('customers.index', compact('customers', 'filter'));
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|unique:customers,phone',
            'email' => 'nullable|string|email',
            'address' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    /**
     * Display the specified customer with sales & payments.
     */
    public function show(Customer $customer)
    {
        $customer->load(['sales', 'payments']);
        $sales = $customer->sales()->latest()->get();
        $payments = $customer->payments()->latest()->get();

        return view('customers.show', compact('customer', 'sales', 'payments'));
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|unique:customers,phone,'.$customer->id,
            'email' => 'nullable|string|email',
            'address' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    /**
     * Dedicated due customers page (alternative to ?filter=due).
     */
    public function dueCustomers()
    {
        $customers = Customer::with(['sales', 'payments'])->get()->filter(function ($c) {
            return $c->due_amount > 0;
        });

        return view('customers.due', compact('customers'));
    }

    /**
     * Show receive payment form for a particular customer.
     * (You requested receive payment on the customer show page, but this route provides a separate form page if needed.)
     */
    public function receivePaymentForm(Customer $customer)
    {
        $customer->load(['sales', 'payments']);

        return view('customers.receive-payment', compact('customer'));
    }

    /**
     * Handle receiving payment for a customer.
     * Creates a Payment record and redirects to customer show.
     */
    public function receivePayment(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'method' => 'nullable|in:cash,card,bank,cheque',
            'reference' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
            // optional sale_id if you want to attach this payment to a specific sale
            'sale_id' => 'nullable|exists:sales,id',
        ]);

        // Build payment payload consistent with your payments table
        $payload = [
            'customer_id' => $customer->id,
            'sale_id' => $validated['sale_id'] ?? null,
            'amount' => (int) $validated['amount'],
            'method' => $validated['method'] ?? 'cash',
            'reference' => $validated['reference'] ?? null,
            // created_at will reflect payment_date only if you explicitly want; otherwise use default timestamps
        ];

        if (empty($payload['sale_id'])) {
            $sale = $customer->sales()
                ->where('due_amount', '>', 0)
                ->oldest()
                ->first();

            if ($sale) {
                $payload['sale_id'] = $sale->id;
            }
        }

        $payment = Payment::create($payload);

        // If you want to set a specific created_at from payment_date:
        if (! empty($validated['payment_date'])) {
            $payment->created_at = $validated['payment_date'];
            $payment->save();
        }

        return redirect()->route('customers.show', $customer->id)
            ->with('success', 'Payment received successfully.');
    }

    public function statement(Request $request, Customer $customer)
    {
        $type = $request->get('type', 'full'); // full | due

        $customer->load(['sales.saleItems.product', 'payments']);

        if ($type === 'due') {
            $sales = $customer->sales()
                ->where('due_amount', '>', 0)
                ->orderBy('sale_date')
                ->get();
        } else {
            $sales = $customer->sales()
                ->orderBy('sale_date')
                ->get();
        }

        return view('customers.statement', compact('customer', 'sales', 'type'));
    }
}
