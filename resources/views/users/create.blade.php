@extends('layouts.main')
@section('content')
    <div class="container-fluid">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                    <h2 class="text-xl font-bold mb-4">Add New User</h2>

                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label>Name</label>
                            <input type="text" name="name" class="w-full border-gray-300 rounded-md">
                        </div>

                        <div class="mb-4">
                            <label>Email</label>
                            <input type="email" name="email" class="w-full border-gray-300 rounded-md">
                        </div>

                        <div class="mb-4">
                            <label>Password</label>
                            <input type="password" name="password" class="w-full border-gray-300 rounded-md">
                        </div>

                        <div class="mb-4">
                            <label>Role</label>
                            <select name="roles" class="w-full border-gray-300 rounded-md">
                                <option value="">Select Role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role }}">{{ $role }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create User
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection
