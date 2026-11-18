
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 p-4 sm:p-6">

    <div class="max-w-4xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="mb-6">

            <a href="{{ route('departments.index') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-gray-500 hover:text-[#781267] transition">
                <i class="fas fa-arrow-left"></i>
                Back to Departments
            </a>

            <div class="mt-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#781267] mb-2">
                    ORGANIZATION / DEPARTMENTS
                </p>

                <h1 class="text-2xl font-bold text-gray-800">
                    Create New Department
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Add a new department to your organization.
                </p>
            </div>

        </div>


        <!-- ERROR MESSAGES -->
        @if($errors->any())

            <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-5">

                <p class="font-semibold text-sm mb-2">
                    Please fix the following errors:
                </p>

                <ul class="list-disc pl-5 text-xs space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <!-- FORM CARD -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <!-- CARD HEADER -->
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 flex items-center justify-center rounded-lg"
                         style="background-color: #f8edf6; color: #781267;">
                        <i class="fas fa-building text-lg"></i>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-gray-800">
                            Department Information
                        </h2>

                        <p class="text-xs text-gray-500 mt-1">
                            Enter the basic details below.
                        </p>
                    </div>

                </div>

            </div>


            <!-- FORM BODY -->
            <form action="{{ route('departments.store') }}" method="POST">

                @csrf

                <div class="p-5 sm:p-6 space-y-5">

                    <!-- DEPARTMENT NAME -->
                    <div>

                        <label class="block text-xs font-semibold text-gray-700 mb-2">
                            Department Name <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Enter department name"
                            required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:border-[#781267] focus:ring-1 focus:ring-[#781267] outline-none transition">

                        @error('name')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- DEPARTMENT CODE -->
                    <div>

                        <label class="block text-xs font-semibold text-gray-700 mb-2">
                            Department Code <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="department_code"
                            value="{{ old('department_code') }}"
                            placeholder="Enter department code (e.g. HR)"
                            required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:border-[#781267] focus:ring-1 focus:ring-[#781267] outline-none transition">

                        @error('department_code')
                            <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                        @enderror

                    </div>

                </div>


                <!-- FORM FOOTER -->
                <div class="px-5 sm:px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-2">

                    <!-- CANCEL -->
                    <a href="{{ route('departments.index') }}"
                       class="px-3 py-2 rounded-md border border-gray-300 bg-white text-gray-600 hover:bg-gray-100 text-xs font-semibold transition">
                        Cancel
                    </a>


                    <!-- CREATE BUTTON -->
                    <button
                        type="submit"
                        style="background-color: #781267;"
                        class="px-4 py-2 rounded-md text-white hover:opacity-90 text-xs font-semibold transition shadow-sm">

                        <i class="fas fa-plus mr-1"></i>
                        Create Department

                    </button>

                </div>

            </form>

        </div>


        <!-- FOOTER -->
        <p class="text-xs text-gray-400 text-center mt-6">
            Employee Information System · Department Management
        </p>

    </div>

</div>

@endsection
