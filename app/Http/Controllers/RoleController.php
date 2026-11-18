<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Department;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')
            ->latest()
            ->get();

        $departments = Department::pluck('name', 'id');

        return view('role.index', compact(
            'roles',
            'departments'
        ));
    }

    public function create()
    {
        $permissions = Permission::orderBy('sort_order')->get();

        $departments = Department::orderBy('name')->get();

        return view('role.create', compact(
            'permissions',
            'departments'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_code' => 'required|string|max:50|unique:roles,role_code',
            'department_id' => 'nullable|exists:departments,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'role_code' => $validated['role_code'],
            'department_id' => $validated['department_id'] ?? null,
            'guard_name' => 'web',
        ]);

        $selectedPermissions = Permission::whereIn(
            'id',
            $validated['permissions'] ?? []
        )->get();

        $role->syncPermissions($selectedPermissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role created successfully!');
    }

    public function edit($id)
{
    $role = Role::with('permissions')->findOrFail($id);

    $permissions = Permission::orderBy('sort_order')->get();

    $departments = Department::orderBy('name')->get();

    return view('role.edit', compact(
        'role',
        'permissions',
        'departments'
    ));
}

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_code' => 'required|string|max:50|unique:roles,role_code,' . $id,
            'department_id' => 'nullable|exists:departments,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
            'role_code' => $validated['role_code'],
            'department_id' => $validated['department_id'] ?? null,
        ]);

        $selectedPermissions = Permission::whereIn(
            'id',
            $validated['permissions'] ?? []
        )->get();

        $role->syncPermissions($selectedPermissions);

        return redirect()
            ->route('roles.index')
            ->with('success', 'Role updated successfully!');
    }
}
