@extends('layouts.main')

@section('content')
    <div class="container">

        {{-- <div class="d-flex justify-content-between mb-3">
            <h3>User Details</h3>

            <a href="{{ route('users.index') }}" class="btn btn-secondary">
                ← Back
            </a>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Name:</div>
                    <div class="col-md-9">{{ $user->name }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Email:</div>
                    <div class="col-md-9">{{ $user->email }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Roles:</div>
                    <div class="col-md-9">
                        @forelse($user->roles as $role)
                            <span class="badge bg-primary">
                                {{ ucfirst($role->name) }}
                            </span>
                        @empty
                            <span class="text-muted">No role assigned</span>
                        @endforelse
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-3 fw-bold">Created At:</div>
                    <div class="col-md-9">
                        {{ $user->created_at->format('d M Y') }}
                    </div>
                </div>

            </div>
        </div> --}}

        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Details') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div class="mb-6">
                            <div class="font-bold text-gray-700 mb-2">Name:</div>
                            <div class="p-2 bg-gray-100 rounded border">{{ $user->name }}</div>
                        </div>

                        <div class="mb-6">
                            <div class="font-bold text-gray-700 mb-2">Email:</div>
                            <div class="p-2 bg-gray-100 rounded border">{{ $user->email }}</div>
                        </div>

                        <div class="mb-6">
                            <div class="font-bold text-gray-700 mb-2">Assigned Roles:</div>
                            <div class="p-2 bg-gray-100 rounded border">
                                @if (!empty($user->getRoleNames()))
                                    @foreach ($user->getRoleNames() as $v)
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                            {{ ucfirst($v) }}
                                        </span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">No roles assigned</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-start mt-6">
                            <a href="{{ route('users.index') }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                &larr; Back to Users
                            </a>
                            <a href="{{ route('users.edit', $user->id) }}"
                                class="ml-4 bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Edit This User
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
