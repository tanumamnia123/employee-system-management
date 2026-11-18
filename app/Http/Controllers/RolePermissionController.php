<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    // Permission Management Page
    public function index()
    {
        $roles = Role::with('permissions')->get();

        // All permissions
        $permissions = Permission::orderBy('sort_order')->get();

        // Only Menu permissions
        $menus = Permission::where('type', 'menu')
            ->orderBy('sort_order')
            ->get();

        // Only Action permissions
        $actionPermissions = Permission::where('type', 'action')
            ->orderBy('sort_order')
            ->get();

        $users = User::with('roles')->get();

$hrUsers = User::role('Human Resource')
    ->with('permissions')
    ->get();
$selectedHr = null;

if (request()->filled('user_id')) {
    $selectedHr = User::role('Human Resource')
        ->with('permissions')
        ->findOrFail(request('user_id'));
}
        return view('permissions.index', compact(
            'roles',
            'permissions',
            'menus',
            'actionPermissions',
            'users',
             'hrUsers',
             'selectedHr'
        ));
    }


    // Create New Menu
    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name',
            'label' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:permissions,id',
            'sort_order' => 'required|integer|min:0',
        ]);

        // Parent must be a menu
        if (!empty($validated['parent_id'])) {

            $parent = Permission::findOrFail($validated['parent_id']);

            if ($parent->type !== 'menu') {
                return back()->withErrors([
                    'parent_id' => 'Parent must be a menu item.'
                ])->withInput();
            }
        }

        Permission::create([
            'name' => $validated['name'],
            'label' => $validated['label'],
            'type' => 'menu',
            'parent_id' => $validated['parent_id'] ?? null,
            'sort_order' => $validated['sort_order'],
            'guard_name' => 'web',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('permissions.index')
            ->with('success', 'Menu created successfully!');
    }


    // Assign Menu + Action Permissions to Roles
    public function assignPermissions(Request $request)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'nullable|array',
            'permissions.*.*' => 'exists:permissions,id',
        ]);

        $allPermissions = $validated['permissions'] ?? [];

        foreach (Role::all() as $role) {

            $permissionIds = $allPermissions[$role->id] ?? [];

            $permissions = Permission::whereIn('id', $permissionIds)
                ->where('guard_name', $role->guard_name)
                ->get();

            $role->syncPermissions($permissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('permissions.index')
            ->with('success', 'Role permissions updated successfully!');
    }
    
public function assignUserPermissions(Request $request)
{
    $validated = $request->validate([
        'user_id' => 'required|exists:users,id',
        'permissions' => 'nullable|array',
        'permissions.*' => 'required|exists:permissions,id',
    ]);

    $hrUser = User::role('Human Resource')
        ->findOrFail($validated['user_id']);

    $permissionIds = Permission::whereIn(
        'id',
        $validated['permissions'] ?? []
    )
    ->whereIn('type', ['menu', 'action'])
    ->where('guard_name', 'web')
    ->pluck('id')
    ->toArray();

    $hrUser->syncPermissions($permissionIds);

    app(PermissionRegistrar::class)->forgetCachedPermissions();

    return redirect()
        ->route('permissions.index', ['user_id' => $hrUser->id])
        ->with('success', 'Individual HR permissions updated successfully!');
}

}
