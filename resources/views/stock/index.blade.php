@extends('layouts.main')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Stock Entries</h3>
            <a href="{{ route('stock.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add Stock Entry
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Product</th>
                            <th>Qty Added</th>
                            <th>Reference</th>
                            <th>Date</th>
                            <th>Note</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($entries as $entry)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $entry->product->category->name ?? '-' }}</td>
                                <td>{{ $entry->product->name }}</td>
                                <td>{{ $entry->quantity_added }}</td>
                                <td>{{ $entry->reference ?? '-' }}</td>
                                <td>{{ $entry->entry_date ?? '-' }}</td>
                                <td>{{ $entry->note ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('stock.edit', $entry->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('stock.destroy', $entry->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete this entry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">No stock entries found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $entries->links() }}
        </div>

    </div>
@endsection
