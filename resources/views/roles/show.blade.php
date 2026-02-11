@extends('layouts.main')
@section('content')
    <div class="container">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Role Details') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">

                        <div class="mb-6">
                            <h3 class="font-bold text-xl text-gray-800 mb-2">
                                Role: <span class="text-indigo-600">{{ ucfirst($role->name) }}</span>
                            </h3>
                        </div>

                        <div class="mb-6">
                            <div class="font-bold text-gray-700 mb-2">Assigned Permissions:</div>
                            <div class="bg-gray-50 p-4 rounded border">
                                @if (!empty($rolePermissions))
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                                        @foreach ($rolePermissions as $v)
                                            <div class="flex items-center">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded text-sm font-medium bg-green-100 text-green-800">
                                                    ✔ {{ $v->name }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-500 italic">No permissions assigned to this role.</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-start mt-6">
                            <a href="{{ route('roles.index') }}"
                                class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                &larr; Back to Roles
                            </a>
                            <a href="{{ route('roles.edit', $role->id) }}"
                                class="ml-4 bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Edit This Role
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
