
@extends('layouts.app')

@section('content')

@php
    $selectedPermissionIds = $selectedHr
        ? $selectedHr->permissions->pluck('id')->toArray()
        : [];

    $hrPermissionCount = $hrUsers->sum(function ($hr) {
        return $hr->permissions->count();
    });
@endphp

<div class="min-h-screen bg-gray-50 p-4 sm:p-6 lg:p-8">
    <div class="max-w-7xl mx-auto">

        {{-- PAGE HEADER --}}
        <div class="mb-7">
            <p class="text-xs font-bold tracking-wider text-purple-700 uppercase">
                System Settings / Access Control
            </p>

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mt-2">
                HR Permission Management
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Manage and monitor individual access permissions assigned to HR users.
            </p>
        </div>

        {{-- ALERTS --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-7">

            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total HR Users</p>
                <div class="flex items-center justify-between mt-3">
                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $hrUsers->count() }}
                    </h2>
                    <div class="h-11 w-11 rounded-xl bg-purple-50 text-purple-700 flex items-center justify-center">
                        <span class="text-xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Available Permissions</p>
                <div class="flex items-center justify-between mt-3">
                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $actionPermissions->count() }}
                    </h2>
                    <div class="h-11 w-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                        <span class="text-xl">🔐</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total Individual Grants</p>
                <div class="flex items-center justify-between mt-3">
                    <h2 class="text-3xl font-bold text-gray-900">
                        {{ $hrPermissionCount }}
                    </h2>
                    <div class="h-11 w-11 rounded-xl bg-green-50 text-green-700 flex items-center justify-center">
                        <span class="text-xl">✓</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- HR PERMISSION OVERVIEW --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-7">

            <div class="p-5 border-b border-gray-100">
                <h2 class="text-lg font-bold text-gray-900">
                    HR Access Overview
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    See which individual permissions are assigned to each HR user.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-5 py-4 font-semibold">HR User</th>
                            <th class="px-5 py-4 font-semibold">Email</th>
                            <th class="px-5 py-4 font-semibold">Assigned Permissions</th>
                            <th class="px-5 py-4 font-semibold">Access Details</th>
                            <th class="px-5 py-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">

                        @forelse($hrUsers as $hr)
                            @php
                                $hrPermissions = $hr->permissions;
                            @endphp

                            <tr class="hover:bg-gray-50">

                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">
                                        {{ $hr->name }}
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        HR User
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $hr->email }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                                        {{ $hrPermissions->count() }} Permissions
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-1.5">
                                        @forelse($hrPermissions as $permission)
                                            <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">
                                                {{ $permission->label ?: $permission->name }}
                                            </span>
                                        @empty
                                            <span class="text-xs text-gray-400">
                                                No individual permissions assigned
                                            </span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('permissions.index', ['user_id' => $hr->id]) }}"
                                       class="inline-flex items-center rounded-lg bg-purple-700 px-3 py-2 text-xs font-semibold text-white hover:bg-purple-800">
                                        Manage Access
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                    No HR users found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- SELECT HR --}}
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5 mb-7">

            <h2 class="text-lg font-bold text-gray-900">
                Manage Individual Permissions
            </h2>

            <p class="text-sm text-gray-500 mt-1 mb-5">
                Select an HR user to view or update their individual permissions.
            </p>

            <form action="{{ route('permissions.index') }}" method="GET">
                <div class="flex flex-col sm:flex-row gap-3 sm:items-end">

                    <div class="w-full sm:max-w-md">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Select HR User
                        </label>

                        <select name="user_id"
                                onchange="this.form.submit()"
                                class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-purple-500 focus:ring-purple-500">

                            <option value="">Choose HR User</option>

                            @foreach($hrUsers as $hr)
                                <option value="{{ $hr->id }}"
                                    {{ $selectedHr && $selectedHr->id == $hr->id ? 'selected' : '' }}>
                                    {{ $hr->name }} ({{ $hr->email }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>
            </form>

        </div>

        {{-- PERMISSION EDITOR --}}
        @if($selectedHr)

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden mb-7">

                <div class="p-5 border-b border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div>
                            <h2 class="text-lg font-bold text-gray-900">
                                Access Settings
                            </h2>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ $selectedHr->name }} — {{ $selectedHr->email }}
                            </p>
                        </div>

                        <span class="inline-flex w-fit rounded-full bg-purple-50 px-3 py-1.5 text-xs font-semibold text-purple-700">
                            {{ count($selectedPermissionIds) }} Selected
                        </span>

                    </div>
                </div>

                <form action="{{ route('permissions.user.assign') }}" method="POST">
                    @csrf

                    <input type="hidden" name="user_id" value="{{ $selectedHr->id }}">

                    <div class="p-5">

                        {{-- MAIN MENU PERMISSIONS --}}
                        <div class="mb-7">
                            <h3 class="text-sm font-bold text-gray-800">
                                Main Menu Permissions
                            </h3>

                            <p class="text-xs text-gray-500 mt-1 mb-4">
                                Select the menus and submenu pages this HR user can access.
                            </p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                                @forelse($menus as $menu)

                                    @php
                                        $isChecked = in_array($menu->id, $selectedPermissionIds);
                                    @endphp

                                    <label class="flex items-start gap-3 rounded-xl border p-4 cursor-pointer
                                        {{ $isChecked ? 'border-purple-300 bg-purple-50' : 'border-gray-200 hover:border-purple-200' }}">

                                        <input
    type="checkbox"
    name="permissions[]"
    value="{{ $menu->id }}"
    {{ $isChecked ? 'checked' : '' }}
    class="parent-menu-checkbox mt-1 h-4 w-4 rounded border-gray-300 text-purple-700 focus:ring-purple-500">

                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $menu->label ?: $menu->name }}
                                            </p>

                                            <p class="text-xs text-gray-500 mt-1">
                                                {{ $menu->parent_id ? 'Submenu' : 'Main Menu' }}
                                            </p>

                                            <span class="inline-block mt-2 text-xs font-semibold
                                                {{ $isChecked ? 'text-green-700' : 'text-gray-400' }}">
                                                {{ $isChecked ? 'Access Granted' : 'Not Assigned' }}
                                            </span>
                                        </div>

                                    </label>

                                @empty
                                    <p class="text-sm text-gray-500">
                                        No menu permissions available.
                                    </p>
                                @endforelse

                            </div>
                        </div>

                        {{-- ACTION PERMISSIONS --}}
                        <div class="mb-5">
                            <h3 class="text-sm font-bold text-gray-800">
                                Employee Module Permissions
                            </h3>

                            <p class="text-xs text-gray-500 mt-1">
                                Select the actions this HR user is allowed to perform.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                            @forelse($actionPermissions as $permission)

                                @php
                                    $isChecked = in_array($permission->id, $selectedPermissionIds);
                                @endphp

                                <label class="flex items-start gap-3 rounded-xl border p-4 cursor-pointer transition
                                    {{ $isChecked ? 'border-purple-300 bg-purple-50' : 'border-gray-200 hover:border-purple-200' }}">

                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->id }}"
                                        {{ $isChecked ? 'checked' : '' }}
                                        class="mt-1 h-4 w-4 rounded border-gray-300 text-purple-700 focus:ring-purple-500">

                                    <div>
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $permission->label ?: $permission->name }}
                                        </p>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $permission->name }}
                                        </p>

                                        <span class="inline-block mt-2 text-xs font-semibold
                                            {{ $isChecked ? 'text-green-700' : 'text-gray-400' }}">
                                            {{ $isChecked ? 'Access Granted' : 'Not Assigned' }}
                                        </span>
                                    </div>

                                </label>

                            @empty
                                <p class="text-sm text-gray-500">
                                    No action permissions available.
                                </p>
                            @endforelse

                        </div>

                    </div>

                    {{-- SAVE BUTTON --}}
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-gray-100 bg-gray-50 px-5 py-4">

                        <p class="text-xs text-gray-500">
                            Changes will replace this user's previous individual permission selection.
                        </p>

                        <button type="submit"
                                class="rounded-xl bg-purple-700 px-5 py-3 text-sm font-semibold text-white hover:bg-purple-800">
                            Save Permissions
                        </button>

                    </div>

                </form>
            </div>

        @else

            <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-8 text-center">
                <div class="text-3xl mb-3">🔐</div>
                <h3 class="font-semibold text-gray-800">
                    Select an HR user
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Choose an HR user above to manage their individual access permissions.
                </p>
            </div>

        @endif

    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const parentMap = @json($menus->pluck('parent_id', 'id'));

    document.querySelectorAll('input[name="permissions[]"]').forEach(function (checkbox) {

        checkbox.addEventListener('change', function () {

            const parentId = parentMap[this.value];

            // Submenu select hone par parent menu bhi select hoga
            if (this.checked && parentId) {

                const parentCheckbox = document.querySelector(
                    '.parent-menu-checkbox[value="' + parentId + '"]'
                );

                if (parentCheckbox) {
                    parentCheckbox.checked = true;
                }
            }

        });

    });

});
</script>


@endsection
