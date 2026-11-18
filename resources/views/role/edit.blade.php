@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gray-50 text-gray-900 p-4 sm:p-6">

    <div class="max-w-5xl mx-auto">

        <!-- PAGE HEADER -->
        <div class="mb-5">
            <h1 class="text-xl font-bold text-gray-800">
                Edit Role
            </h1>

            <div class="flex items-center gap-2 text-xs text-gray-500 mt-2">
                <span>Roles</span>
                <span>›</span>
                <span class="text-gray-800 font-medium">Edit</span>
            </div>
        </div>

        <!-- ERROR MESSAGES -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-5">
                <p class="font-semibold mb-2">
                    Please fix these errors:
                </p>

                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- EDIT ROLE FORM -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">

            <form action="{{ route('roles.update', $role->id) }}" method="POST">

                @csrf
                @method('PUT')

                <!-- ROLE INFORMATION -->
                <div class="p-5 sm:p-6">

                    <div class="space-y-4">

                        <!-- ROLE NAME -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Role Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $role->name) }}"
                                placeholder="Enter role name"
                                required
                                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                            >

                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- ROLE CODE -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Role Code
                            </label>

                            <input
                                type="text"
                                name="role_code"
                                value="{{ old('role_code', $role->role_code) }}"
                                placeholder="Enter role code"
                                required
                                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 placeholder-gray-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition"
                            >

                            @error('role_code')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- DEPARTMENT -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Department Name
                            </label>

                            <select
                                name="department_id"
                                class="w-full bg-white border border-gray-300 rounded-md px-3 py-2.5 text-sm text-gray-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none"
                            >
                                <option value="">Select Department</option>

                                @foreach($departments as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        {{ old('department_id', $role->department_id) == $department->id ? 'selected' : '' }}
                                    >
                                        {{ $department->name }} ({{ $department->department_code }})
                                    </option>
                                @endforeach
                            </select>

                            @error('department_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PERMISSIONS -->
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-2">
                                Permissions
                            </label>

                            <div class="bg-gray-50 border border-gray-200 rounded-md p-4 h-[280px] overflow-y-auto">

                                @php
                                    $assignedPermissions = old(
                                        'permissions',
                                        $role->permissions->pluck('id')->toArray()
                                    );

                                    $assignedPermissions = array_map(
                                        'intval',
                                        $assignedPermissions ?? []
                                    );
                                @endphp

                                @forelse($permissions->whereNull('parent_id') as $parent)

                                    @php
                                        $children = $permissions->where('parent_id', $parent->id);
                                    @endphp

                                    <div class="mb-3">

                                        <!-- PARENT PERMISSION -->
                                        <label class="flex items-center gap-2 text-sm text-gray-800 font-medium cursor-pointer mb-2">

                                            <input
                                                type="checkbox"
                                                name="permissions[]"
                                                value="{{ $parent->id }}"
                                                @checked(in_array((int) $parent->id, $assignedPermissions, true))
                                                class="h-4 w-4 accent-blue-600 cursor-pointer"
                                            >

                                            {{ $parent->label ?: $parent->name }}

                                        </label>

                                        <!-- CHILD PERMISSIONS -->
                                        @if($children->count())

                                            <div class="ml-4 pl-4 border-l border-gray-300 space-y-2">

                                                @foreach($children as $child)

                                                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">

                                                        <input
                                                            type="checkbox"
                                                            name="permissions[]"
                                                            value="{{ $child->id }}"
                                                            @checked(in_array((int) $child->id, $assignedPermissions, true))
                                                            class="h-4 w-4 accent-blue-600 cursor-pointer"
                                                        >

                                                        {{ $child->label ?: $child->name }}

                                                    </label>

                                                @endforeach

                                            </div>

                                        @endif

                                    </div>

                                @empty

                                    <p class="text-sm text-gray-500 text-center py-8">
                                        No permissions available.
                                        Please create menu permissions first.
                                    </p>

                                @endforelse

                            </div>

                            @error('permissions')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- IMPORTANT NOTICE -->
                        <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">

                            <h3 class="text-sm font-bold text-yellow-800 mb-2">
                                <span class="mr-1">ⓘ</span>
                                Important Notice:
                            </h3>

                            <ul class="list-disc pl-5 space-y-1 text-xs text-yellow-700">
                                <li>
                                    After updating a role, verify its hierarchy management settings.
                                </li>

                                <li>
                                    Role permissions determine access to specific menu items and features.
                                </li>

                                <li>
                                    Make sure to configure role hierarchy settings to establish proper department access levels.
                                </li>
                            </ul>

                        </div>

                    </div>
                </div>

                <!-- FORM FOOTER -->
                <div class="px-5 sm:px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end gap-3">

                    <!-- CANCEL -->
                    <a
                        href="{{ route('roles.index') }}"
                        class="px-4 py-2 rounded-md border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 text-xs font-semibold transition"
                    >
                        CANCEL
                    </a>

                    <!-- UPDATE ROLE -->
                    <button
                        type="submit"
                        class="px-5 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition shadow-sm"
                    >
                        Update Role
                    </button>

                </div>

            </form>

        </div>

        <!-- FOOTER -->
        <p class="text-xs text-gray-400 text-center mt-6">
            Employee Information System · Role Management
        </p>

    </div>

</div>

@endsection
