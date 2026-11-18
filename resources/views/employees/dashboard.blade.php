@extends('layouts.app')

@section('title', 'Employee Dashboard')

@section('content')

<div class="min-h-screen bg-gray-100 p-6">

    {{-- Header --}}
    <div class="bg-white rounded-xl shadow p-6 mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Employee Dashboard
            </h1>

            <p class="text-gray-500 mt-1">
                Welcome, {{ $employee->user->name ?? 'Employee' }}
            </p>
        </div>

        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-lg text-sm">
            {{ $employee->employment_status ?? 'Active' }}
        </span>
    </div>

    {{-- Profile Section --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <div class="bg-white rounded-xl shadow p-6 md:col-span-1">

            <div class="flex flex-col items-center text-center">

                @if($employee->profile_picture)
                    <img
                        src="{{ asset('storage/' . $employee->profile_picture) }}"
                        class="w-28 h-28 rounded-full object-cover border-4 border-gray-200"
                        alt="Profile Picture">
                @else
                    <div class="w-28 h-28 rounded-full bg-gray-200 flex items-center justify-center">
                        <span class="text-3xl font-bold text-gray-500">
                            {{ strtoupper(substr($employee->user->name ?? 'E', 0, 1)) }}
                        </span>
                    </div>
                @endif

                <h2 class="text-xl font-bold mt-4">
                    {{ $employee->user->name ?? '-' }}
                </h2>

                <p class="text-gray-500">
                    {{ $employee->designation ?? 'Designation not assigned' }}
                </p>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $employee->employee_code }}
                </p>

                <a href=""
                   class="mt-4 bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Edit My Profile
                </a>

            </div>
        </div>

        {{-- Employee Information --}}
        <div class="bg-white rounded-xl shadow p-6 md:col-span-2">

            <h2 class="text-lg font-bold mb-5">
                Personal Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-sm text-gray-500">Employee Name</p>
                    <p class="font-semibold">{{ $employee->user->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-semibold">{{ $employee->user->email ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Employee Code</p>
                    <p class="font-semibold">{{ $employee->employee_code }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Phone</p>
                    <p class="font-semibold">{{ $employee->phone ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Designation</p>
                    <p class="font-semibold">{{ $employee->designation ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Joining Date</p>
                    <p class="font-semibold">{{ $employee->joining_date ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Company</p>
                    <p class="font-semibold">{{ $employee->company->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Location</p>
                    <p class="font-semibold">{{ $employee->location->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Department</p>
                    <p class="font-semibold">{{ $employee->department->name ?? '-' }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Employment Status</p>
                    <p class="font-semibold">{{ $employee->employment_status ?? '-' }}</p>
                </div>

            </div>
        </div>

    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <a href=""
           class="bg-white rounded-xl shadow p-6 hover:shadow-lg">
            <h3 class="font-bold text-lg">My Profile</h3>
            <p class="text-gray-500 text-sm mt-2">
                Update profile picture and social links.
            </p>
        </a>

        <a href=""
           class="bg-white rounded-xl shadow p-6 hover:shadow-lg">
            <h3 class="font-bold text-lg">Apply Leave</h3>
            <p class="text-gray-500 text-sm mt-2">
                Submit a new leave application.
            </p>
        </a>

        <a href=""
           class="bg-white rounded-xl shadow p-6 hover:shadow-lg">
            <h3 class="font-bold text-lg">My Leave History</h3>
            <p class="text-gray-500 text-sm mt-2">
                Check pending, approved and rejected leaves.
            </p>
        </a>

    </div>

    {{-- Social Links --}}
    <div class="bg-white rounded-xl shadow p-6">

        <h2 class="text-lg font-bold mb-4">
            My Social Links
        </h2>

        <div class="flex flex-wrap gap-4">

            @if($employee->linkedin_url ?? false)
                <a href="{{ $employee->linkedin_url }}"
                   target="_blank"
                   class="text-blue-600 underline">
                    LinkedIn
                </a>
            @endif

            @if($employee->facebook_url ?? false)
                <a href="{{ $employee->facebook_url }}"
                   target="_blank"
                   class="text-blue-600 underline">
                    Facebook
                </a>
            @endif

            @if($employee->twitter_url ?? false)
                <a href="{{ $employee->twitter_url }}"
                   target="_blank"
                   class="text-blue-600 underline">
                    Twitter
                </a>
            @endif

            @if(!$employee->linkedin_url && !$employee->facebook_url && !$employee->twitter_url)
                <p class="text-gray-500">
                    No social links added yet.
                </p>
            @endif

        </div>

    </div>

</div>

@endsection