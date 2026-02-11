@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Due Customers</h2>

    <a href="{{ route('customers.index') }}" class="btn btn-secondary mb-3">Back</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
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
                    <td>{{ $customer->total_sales_amount }}</td>
                    <td>{{ $customer->total_payments }}</td>
                    <td class="text-danger fw-bold">{{ $customer->due_amount }}</td>
                    <td>
                        <a href="{{ route('customers.show', $customer->id) }}"
                           class="btn btn-info btn-sm">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center">No due customers</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
