
@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<div class="min-h-screen flex bg-gray-100">
    <div class="flex-1">

        <header class="brand-color text-white px-8 py-5">
            <h1 class="text-xl font-bold">Employees</h1>
        </header>

        <div class="p-8">

            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">
                        Employee Management
                    </h2>
                    <p class="text-gray-500 mt-1">
                        Manage all employee records.
                    </p>
                </div>

                {{-- Add Employee --}}
                @if(auth()->user()->hasDirectPermission('employee_create'))
                    <a href="{{ route('employees.create') }}"
                       class="brand-color text-white px-3 py-2 rounded-lg">
                        + Add Employee
                    </a>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-bold text-gray-800">
                        Employee List
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">

                        <thead class="bg-gray-100 text-gray-600">
                            <tr>
                                <th class="px-6 py-4">#</th>
                                <th class="px-6 py-4">Employee Name</th>
                                <th class="px-6 py-4">Role</th>
                                <th class="px-6 py-4">Employee Code</th>
                                <th class="px-6 py-4">Email</th>
                                <th class="px-6 py-4">Phone</th>
                                <th class="px-6 py-4">Designation</th>
                                <th class="px-6 py-4">Joining Date</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">

                            @forelse($employees as $employee)
                                <tr>
                                    <td class="px-6 py-4">
                                        {{ $employees->firstItem() + $loop->index }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $employee->user->name ?? '-' }}
                                    </td>
<td class="px-6 py-4">
    {{ $employee->role ?? '-' }}
</td>
                                    <td class="px-6 py-4">
                                        {{ $employee->employee_code }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $employee->user->email ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $employee->phone ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $employee->designation ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $employee->joining_date ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">

                                            {{-- View Icon --}}
                                            @if(auth()->user()->hasDirectPermission('employee_view'))
                                                <a href="{{ route('employees.show', $employee->id) }}"
                                                   title="View Employee"
                                                   class="text-blue-600 hover:text-blue-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-5 h-5"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="2">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                                                        <circle cx="12" cy="12" r="3"/>
                                                    </svg>
                                                </a>
                                            @endif

                                            {{-- Edit Icon --}}
                                            @if(auth()->user()->hasDirectPermission('employee_edit'))
                                                <a href="{{ route('employees.edit', $employee->id) }}"
                                                   title="Edit Employee"
                                                   class="text-green-600 hover:text-green-800">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                         class="w-5 h-5"
                                                         fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor"
                                                         stroke-width="2">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M16.862 4.487l2.651 2.651M4 20l4.5-1 11-11a2 2 0 00-2.828-2.828l-11 11L4 20z"/>
                                                    </svg>
                                                </a>
                                            @endif

                                            {{-- Delete Icon --}}
                                            @if(auth()->user()->hasDirectPermission('employee_delete'))
                                                <form action="{{ route('employees.destroy', $employee->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this employee?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            title="Delete Employee"
                                                            class="text-red-600 hover:text-red-800">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                             class="w-5 h-5"
                                                             fill="none"
                                                             viewBox="0 0 24 24"
                                                             stroke="currentColor"
                                                             stroke-width="2">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  d="M3 6h18M8 6V4h8v2m-9 0l1 14h8l1-14M10 10v7m4-7v7"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-8 text-center text-gray-500">
                                        No employees found.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="px-6 py-4 border-t bg-white">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                        <p class="text-sm text-gray-600">
                            Showing
                            {{ $employees->firstItem() ?? 0 }}
                            to
                            {{ $employees->lastItem() ?? 0 }}
                            of
                            {{ $employees->total() }} employees
                        </p>

                        <div>
                            {{ $employees->links() }}
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
