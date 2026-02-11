@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Customers</h2>

    <div class="mb-3">
        <a href="{{ route('customers.create') }}" class="btn btn-primary">Add New Customer</a>
        <a href="{{ route('customers.index') }}" class="btn btn-secondary">All</a>
        <a href="{{ route('customers.index', ['filter' => 'due']) }}" class="btn btn-warning">Due Customers</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Total Sales</th>
                <th>Total Paid</th>
                <th>Due</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->total_sales_amount }}</td>
                    <td>{{ $customer->total_payments }}</td>
                    <td>
                        @if($customer->due_amount > 0)
                            <span class="text-danger fw-bold">{{ $customer->due_amount }}</span>
                        @else
                            <span class="text-success fw-bold">Paid</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('customers.destroy', $customer->id) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this customer?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No customers found</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
