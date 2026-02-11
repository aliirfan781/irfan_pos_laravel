@extends('layouts.main')
@section('content')
    <div class="container">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <h2 class="text-xl font-bold mb-4">Create New Role</h2>

                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-gray-700">Role Name</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm"
                                placeholder="e.g., Cashier">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Assign Permissions:</label>
                            <div class="grid grid-cols-3 gap-4">
                                @foreach ($permissions as $permission)
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                            class="rounded border-gray-300 text-indigo-600 shadow-sm">
                                        <span class="ml-2">{{ $permission->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Save Role
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
