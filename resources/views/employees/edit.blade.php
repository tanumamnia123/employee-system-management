@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
<div class="min-h-screen flex bg-gray-100">

    <div class="flex-1">

        <header class="brand-color text-white px-8 py-5">
            <h1 class="text-xl font-bold">Edit Employee</h1>
        </header>

        <div class="p-8">

            {{-- Updated Full Width Card --}}
            <div class="bg-white rounded-xl shadow p-8 w-full max-w-7xl">

                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Update Employee Profile
                </h2>

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                        <ul class="list-disc pl-5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                    action="{{ route('employees.update', $employee->id) }}"
                    enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="grid md:grid-cols-2 gap-6">

                        {{-- Employee Name --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Employee Name *
                            </label>
                            <input type="text" name="name"
                                value="{{ old('name', $employee->user->name) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3"
                                required>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Email *
                            </label>
                            <input type="email" name="email"
                                value="{{ old('email', $employee->user->email) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3"
                                required>
                        </div>

                        {{-- Employee Code --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Employee Code
                            </label>
                            <input type="text"
                                value="{{ $employee->employee_code }}"
                                readonly
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100">
                        </div>

                        {{-- Department --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Department
                            </label>
                            <select name="department_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">

                                <option value="">Select Department</option>

                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Phone Number
                            </label>
                            <input type="text" name="phone"
                                value="{{ old('phone', $employee->phone) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        </div>

                        {{-- Designation --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Designation
                            </label>
                            <input type="text" name="designation"
                                value="{{ old('designation', $employee->designation) }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        </div>

                        {{-- Joining Date --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Joining Date
                            </label>
                            <input type="date" name="joining_date"
                                value="{{ old('joining_date', $employee->joining_date ? \Carbon\Carbon::parse($employee->joining_date)->format('Y-m-d') : '') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">
                        </div>

                        {{-- Role --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Employee Role *
                            </label>
                            <select name="role" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3">

                                <option value="">Select Role</option>

                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}"
                                        {{ old('role', $employee->role) == $role->name ? 'selected' : '' }}>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Company --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Company *
                            </label>
                            <select name="company_id" id="company_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3"
                                required>

                                <option value="">Select Company</option>

                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Location --}}
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Location / Plant *
                            </label>
                            <select name="location_id" id="location_id"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3"
                                required>

                                <option value="">Select Location</option>

                                @foreach($companies as $company)
                                    @foreach($company->locations as $location)
                                        <option value="{{ $location->id }}"
                                            data-company="{{ $company->id }}"
                                            {{ old('location_id', $employee->location_id) == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>

                        {{-- Profile Picture --}}
<div>
    <label class="block text-sm font-medium mb-2">
        Employee Profile Picture
    </label>

    @if($employee->profile_picture)
        <img
            src="{{ asset('storage/' . $employee->profile_picture) }}"
            alt="{{ $employee->user->name }}"
            class="w-24 h-24 rounded-full object-cover border mb-3"
        >
    @else
        <div class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center mb-3">
            <span class="text-gray-500 text-sm">No Image</span>
        </div>
    @endif

    <label class="block text-sm font-medium mb-2">
        Change Profile Picture
    </label>

    <input
        type="file"
        name="profile_picture"
        accept="image/jpeg,image/png,image/jpg"
        class="w-full border border-gray-300 rounded-lg px-4 py-3"
    >

    <p class="text-xs text-gray-500 mt-2">
        JPG, JPEG or PNG. Maximum size 2 MB.
    </p>
</div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-3 mt-8 justify-end">

                        <button type="submit"
                            class="brand-color text-white px-4 py-2 rounded-lg">
                            Update Employee
                        </button>

                        <a href="{{ route('employees') }}"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg">
                            Cancel
                        </a>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- Company-wise Location Dropdown --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const companySelect = document.getElementById('company_id');
    const locationSelect = document.getElementById('location_id');

    function filterLocations() {

        const companyId = companySelect.value;

        Array.from(locationSelect.options).forEach(function(option) {

            if (option.value === '') {
                option.hidden = false;
                return;
            }

            option.hidden = option.dataset.company !== companyId;
        });

        if (
            locationSelect.selectedOptions.length &&
            locationSelect.selectedOptions[0].hidden
        ) {
            locationSelect.value = '';
        }
    }

    companySelect.addEventListener('change', filterLocations);

    filterLocations();

});
</script>

@endsection
