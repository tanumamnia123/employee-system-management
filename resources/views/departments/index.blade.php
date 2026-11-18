@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 px-4 py-6 sm:px-6 lg:px-8">

    <div class="max-w-7xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider mb-2"
                   style="color: #781267;">
                    SYSTEM SETTINGS / ORGANIZATION
                </p>

                <h1 class="text-2xl font-bold text-gray-800">
                    Department Management
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Manage and organize your company departments.
                </p>
            </div>

            <a href="{{ route('departments.create') }}"
               style="background-color: #781267;"
               class="inline-flex items-center justify-center gap-2 text-white px-3 py-2 rounded-md text-xs font-semibold hover:opacity-90 transition shadow-sm">

                <i class="fas fa-plus"></i>
                Add Department
            </a>

        </div>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif


        <!-- SUMMARY CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-7">

            <!-- TOTAL DEPARTMENTS -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Total Departments
                        </p>

                        <h2 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ $departments->count() }}
                        </h2>

                        <p class="text-xs text-gray-400 mt-1">
                            Registered departments
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl"
                         style="background-color: #f8edf6; color: #781267;">
                        <i class="fas fa-building"></i>
                    </div>

                </div>

            </div>


            <!-- LATEST DEPARTMENT -->
            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">

                <div class="flex items-center justify-between">

                    <div>
                        <p class="text-sm font-medium text-gray-500">
                            Latest Department
                        </p>

                        <h2 class="text-lg font-bold text-gray-800 mt-2">
                            {{ $departments->sortByDesc('created_at')->first()?->name ?? 'N/A' }}
                        </h2>

                        <p class="text-xs text-gray-400 mt-1">
                            Recently added department
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl"
                         style="background-color: #f8edf6; color: #781267;">
                        <i class="fas fa-sitemap"></i>
                    </div>

                </div>

            </div>

        </div>


        <!-- DEPARTMENT TABLE -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">

            <!-- TABLE HEADER -->
            <div class="px-5 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                <div>
                    <h2 class="text-lg font-bold text-gray-800">
                        Available Departments
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        View all departments registered in the system.
                    </p>
                </div>

                <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-semibold w-fit"
                      style="background-color: #f8edf6; color: #781267;">

                    <i class="fas fa-layer-group"></i>
                    {{ $departments->count() }} Departments

                </span>

            </div>


            @if($departments->count())

                <!-- TABLE -->
                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200">

                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    ID
                                </th>

                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Department Name
                                </th>

                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Department Code
                                </th>

                                <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider">
                                    Created At
                                </th>

                            </tr>
                        </thead>


                        <tbody class="divide-y divide-gray-100">

                            @foreach($departments as $department)

                                <tr class="hover:bg-purple-50/40 transition duration-200">

                                    <!-- ID -->
                                    <td class="px-6 py-4">

                                        <span class="inline-flex items-center justify-center min-w-8 h-8 px-2 rounded-lg bg-gray-100 text-gray-700 text-xs font-semibold">
                                            #{{ $department->id }}
                                        </span>

                                    </td>


                                    <!-- DEPARTMENT NAME -->
                                    <td class="px-6 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-9 h-9 rounded-lg flex items-center justify-center"
                                                 style="background-color: #f8edf6; color: #781267;">

                                                <i class="fas fa-building text-sm"></i>

                                            </div>

                                            <div>
                                                <p class="font-semibold text-gray-800">
                                                    {{ $department->name }}
                                                </p>

                                                <p class="text-xs text-gray-400 mt-1">
                                                    Department
                                                </p>
                                            </div>

                                        </div>

                                    </td>


                                    <!-- DEPARTMENT CODE -->
                                    <td class="px-6 py-4">

                                        <span class="inline-flex px-3 py-1.5 rounded-md text-xs font-semibold bg-gray-100 text-gray-700">
                                            {{ $department->department_code ?: 'N/A' }}
                                        </span>

                                    </td>


                                    <!-- CREATED DATE -->
                                    <td class="px-6 py-4">

                                        <div class="text-sm text-gray-700 font-medium">
                                            {{ $department->created_at?->format('d M Y') ?? 'N/A' }}
                                        </div>

                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ $department->created_at?->format('h:i A') }}
                                        </div>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                <!-- TABLE FOOTER -->
                <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-2">

                    <p class="text-xs text-gray-500">
                        Showing
                        <span class="font-semibold text-gray-700">
                            {{ $departments->count() }}
                        </span>
                        department records
                    </p>

                    <span class="text-xs text-gray-400">
                        Employee Information System
                    </span>

                </div>


            @else

                <!-- EMPTY STATE -->
                <div class="text-center py-14">

                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
                         style="background-color: #f8edf6; color: #781267;">

                        <i class="fas fa-building text-2xl"></i>

                    </div>

                    <h3 class="text-base font-bold text-gray-800">
                        No Departments Found
                    </h3>

                    <p class="text-sm text-gray-500 mt-2">
                        Start by creating your first department.
                    </p>

                    <a href="{{ route('departments.create') }}"
                       style="background-color: #781267;"
                       class="inline-flex items-center gap-2 mt-5 px-4 py-2 rounded-md text-white text-xs font-semibold hover:opacity-90 transition">

                        <i class="fas fa-plus"></i>
                        Add Department

                    </a>

                </div>

            @endif

        </div>


        <!-- PAGE FOOTER -->
        <p class="text-xs text-gray-400 text-center mt-6">
            Employee Information System · Department Management
        </p>

    </div>

</div>

@endsection
