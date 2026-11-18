
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 text-gray-800 p-4 sm:p-6">
    <div class="max-w-7xl mx-auto">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-purple-700">
                    System Settings / Access Control
                </p>

                <h1 class="text-2xl font-bold text-gray-900 mt-2">
                    Roles Management
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Manage system roles and their common permissions.
                </p>
            </div>

            <a href="{{ route('roles.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl text-white text-sm font-semibold shadow-sm hover:opacity-90"
               style="background-color: #781267;">
                <i class="fas fa-plus"></i>
                Create New Role
            </a>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-5 text-sm">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl mb-5">
                <p class="font-semibold mb-2">Please fix these errors:</p>

                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">

            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Roles</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $roles->count() }}
                </h2>
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Common Permissions</p>
                <h2 class="text-3xl font-bold text-gray-900 mt-2">
                    {{ $roles->sum(fn($role) => $role->permissions->count()) }}
                </h2>
            </div>

        </div>

        {{-- ROLES LIST --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-gray-200">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            Roles List
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            View roles and their common permissions.
                        </p>
                    </div>

                    <div class="relative w-full sm:w-80">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>

                        <input type="text"
                               id="roleSearch"
                               placeholder="Search roles or permissions..."
                               class="w-full border border-gray-300 rounded-xl pl-9 pr-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-500">
                    </div>

                </div>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left" id="rolesTable">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase">ID</th>
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase">Role Name</th>
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase">Role Code</th>
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase">Department</th>
                           
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase">Created At</th>
                            <th class="px-5 py-4 text-xs font-bold text-gray-500 uppercase text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($roles as $role)

                            <tr class="hover:bg-purple-50/40 transition role-row">

                                <td class="px-5 py-4">
                                    {{ $role->id }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-gray-900">
                                        {{ $role->name }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    {{ $role->role_code ?: '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($role->department_id && isset($departments[$role->department_id]))
                                        {{ $departments[$role->department_id] }}
                                    @else
                                        <span class="text-gray-400">Not assigned</span>
                                    @endif
                                </td>

                               

                                <td class="px-5 py-4 text-gray-500 text-xs whitespace-nowrap">
                                    {{ $role->created_at ? $role->created_at->format('d/m/Y') : '-' }}
                                </td>

                                <td class="px-5 py-4">
    <div class="flex items-center justify-center">
        <a href="{{ route('roles.edit', $role->id) }}"
           title="Edit Role"
           class="w-9 h-9 flex items-center justify-center rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 stroke-width="2">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M16.862 4.487l1.687-1.688a2.25 2.25 0 013.182 3.182l-9.88 9.88a4.5 4.5 0 01-1.897 1.13l-3.25.93.93-3.25a4.5 4.5 0 011.13-1.897l8.098-8.287z"/>

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M19.5 7.125L16.875 4.5"/>
            </svg>

        </a>
    </div>
</td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-10 text-gray-500">
                                    No roles found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

                {{-- NO SEARCH RESULTS --}}
                <div id="noSearchResults"
                     class="hidden text-center py-8 text-sm text-gray-500">
                    No matching roles found.
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="px-5 py-4 bg-gray-50 border-t border-gray-200">
                <p class="text-xs text-gray-500">
                    Total Records:
                    <strong class="text-gray-900">{{ $roles->count() }}</strong>
                </p>
            </div>

        </div>

    </div>
</div>

{{-- SEARCH SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('roleSearch');
    const rows = document.querySelectorAll('.role-row');
    const noResults = document.getElementById('noSearchResults');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {

        const searchValue = this.value.toLowerCase().trim();
        let visibleCount = 0;

        rows.forEach(function (row) {

            const isVisible = row.textContent
                .toLowerCase()
                .includes(searchValue);

            row.style.display = isVisible ? '' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        noResults.classList.toggle(
            'hidden',
            visibleCount > 0 || rows.length === 0
        );
    });
});
</script>

@endsection
