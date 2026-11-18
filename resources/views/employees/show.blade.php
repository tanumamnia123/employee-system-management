
@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Employee Details</h1>
            <p class="text-gray-500">View complete employee information</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('employees.edit', $employee->id) }}"
               class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                Edit Employee
            </a>

            <a href="{{ route('employees') }}"
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                Back
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <div class="flex flex-col sm:flex-row items-center gap-6 border-b pb-6 mb-6">

            @if($employee->profile_picture)
                <img src="{{ asset('storage/' . $employee->profile_picture) }}"
                     alt="Employee Profile"
                     class="w-32 h-32 rounded-full object-cover border-4 border-gray-200">
            @else
                <div class="w-32 h-32 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                    No Image
                </div>
            @endif

            <div class="text-center sm:text-left">
                <h2 class="text-2xl font-bold text-gray-800">
                    {{ $employee->user->name ?? 'N/A' }}
                </h2>

                <p class="text-gray-500">{{ $employee->designation ?? 'N/A' }}</p>

                <p class="text-blue-600 font-semibold mt-1">
                    {{ $employee->employee_code }}
                </p>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            Personal & Employment Information
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500">Employee Name</p>
                <p class="font-medium">{{ $employee->user->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">{{ $employee->user->email ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Employee Code</p>
                <p class="font-medium">{{ $employee->employee_code }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium">{{ $employee->phone ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Designation</p>
                <p class="font-medium">{{ $employee->designation ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Role</p>
                <p class="font-medium">{{ $employee->role ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Company</p>
                <p class="font-medium">{{ $employee->company->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Location</p>
                <p class="font-medium">{{ $employee->location->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Department</p>
                <p class="font-medium">{{ $employee->department->name ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Joining Date</p>
                <p class="font-medium">
                    {{ $employee->joining_date ?? 'N/A' }}
                </p>
            </div>

            <div>
    <p class="text-sm text-gray-500">Employment Status</p>
    <span class="inline-block mt-1 px-3 py-1 rounded-full bg-green-100 text-green-700 font-medium">
        {{ $employee->employment_status ?? 'N/A' }}
    </span>
</div>
        </div>
    </div>
</div>
@endsection
