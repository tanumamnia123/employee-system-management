@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')
<div class="min-h-screen flex bg-gray-100">

   

    <div class="flex-1">
        <header class="brand-color text-white px-8 py-5">
            <h1 class="text-xl font-bold">Add Employee</h1>
        </header>

        <div class="p-8">
            <div class="bg-white rounded-xl shadow p-8 max-w-5xl">
                <h2 class="text-xl font-bold text-gray-800 mb-6">
                    Create Employee Profile
                </h2>
{{-- Success Message --}}
@if(session('success'))
    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-5">
        {{ session('success') }}
    </div>
@endif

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
      action="{{ route('employees.store') }}"
      enctype="multipart/form-data">
    @csrf

                    <div class="grid md:grid-cols-2 gap-6">

                       <div>
    <label class="block text-sm font-medium mb-2">
        Employee Name <span class="text-red-500">*</span>
    </label>

    <input type="text" name="name" value="{{ old('name') }}"
        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none"
        placeholder="Enter employee name">
</div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Email <span class="text-red-500">*</span></label>
                            <input type="email" value="{{ old('email') }}" name="email"
                                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none"
                                placeholder="Enter email address">
                        </div>

                        <div>
    <label class="block text-sm font-medium mb-2">
        Employee Code
    </label>

    <input
        type="text"
        name="employee_code"
        value="{{ $nextEmployeeCode }}"
        readonly
        class="w-full border border-gray-300 rounded-lg px-4 py-3 bg-gray-100"
    >
</div>
{{-- Department Dropdown --}}
<div>
    <label class="block text-sm font-medium mb-2">
        Department
    </label>

    <select name="department_id"
        class="w-full border border-gray-300 rounded-lg px-4 py-3">

        <option value="">Select Department</option>

        @foreach($departments as $department)
            <option value="{{ $department->id }}"
                {{ old('department_id') == $department->id ? 'selected' : '' }}>
                {{ $department->name }}
            </option>
        @endforeach

    </select>
</div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none"
                                placeholder="Enter phone number">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Designation</label>
                            <input type="text" name="designation"    value="{{ old('designation') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none"
                                placeholder="Enter designation">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Joining Date</label>
                            <input type="date" name="joining_date"  value="{{ old('joining_date') }}"
                                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none">
                        </div>
                        <div>
    <label class="block text-sm font-medium mb-2">
        Employee Role <span class="text-red-500">*</span>
    </label>
<select name="role" required
    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none">

    <option value="">Select Role</option>

    @foreach($roles as $role)
        <option value="{{ $role->name }}"
            {{ old('role') == $role->name ? 'selected' : '' }}>
            {{ $role->name }}
        </option>
    @endforeach

</select>
</div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Password <span class="text-red-500">*</span></label>
                            <input type="password" name="password"
                                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none"
                                placeholder="Create login password">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Profile Picture</label>
                            <input type="file" name="profile_picture"
                                accept="image/*"
                                 class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-0 focus:outline-none">
                        </div>
{{-- Company Dropdown --}}
<div>
    <label class="block text-sm font-medium mb-2">
        Company <span class="text-red-500">*</span>
    </label>

    <select name="company_id" id="company_id"
        class="w-full border border-gray-300 rounded-lg px-4 py-3"
        required>

        <option value="">Select Company</option>

        @foreach($companies as $company)
            <option value="{{ $company->id }}"
                {{ old('company_id') == $company->id ? 'selected' : '' }}>
                {{ $company->name }}
            </option>
        @endforeach
    </select>
</div>

{{-- Location Dropdown --}}
<div>
    <label class="block text-sm font-medium mb-2">
        Location / Plant <span class="text-red-500">*</span>
    </label>

    <select name="location_id" id="location_id"
        class="w-full border border-gray-300 rounded-lg px-4 py-3"
        required>

        <option value="">Select Location</option>

        @foreach($companies as $company)
            @foreach($company->locations as $location)
                <option
                    value="{{ $location->id }}"
                    data-company="{{ $company->id }}"
                    {{ old('location_id') == $location->id ? 'selected' : '' }}>
                    {{ $location->name }}
                </option>
            @endforeach
        @endforeach
    </select>
</div>
                    </div>

                    <div class="flex gap-3 mt-8 justify-end">
    <button type="submit"
        class="brand-color text-white px-3 py-2 rounded-lg">
        Save Employee
    </button>

    <a href="{{ route('hr.dashboard') }}"
        class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg">
        Cancel
    </a>
</div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
