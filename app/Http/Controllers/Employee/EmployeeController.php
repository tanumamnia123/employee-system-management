<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Company;
use App\Models\Department;

class EmployeeController extends Controller
{
    // Check whether user is Head Office HR
    private function isHeadOfficeHR()
    {
        $user = auth()->user();

        return $user->hasRole('Human Resource')
            && $user->locations()
                ->where('locations.name', 'Head Office')
                ->exists();
    }

    // Check individual permission
    // Head Office HR automatically gets all permissions
    private function checkPermission($permission)
    {
        $user = auth()->user();

        if ($this->isHeadOfficeHR()) {
            return;
        }

        if (!$user->hasDirectPermission($permission)) {
            abort(403, 'You are not allowed to perform this action.');
        }
    }

    // Check employee location access for Location HR
    private function checkEmployeeLocationAccess(Employee $employee)
    {
        $user = auth()->user();

        // Head Office HR can access all employees
        if ($this->isHeadOfficeHR()) {
            return;
        }

        // Restrict only Location HR to assigned locations
        if ($user->hasRole('Human Resource')) {
            $locationIds = $user->locations()->pluck('locations.id');

            if (!$locationIds->contains($employee->location_id)) {
                abort(403, 'You cannot access employees from another location.');
            }
        }
    }

    // Employee List
    public function index()
    {
        $this->checkPermission('employee_view');

        $user = auth()->user();

        if ($this->isHeadOfficeHR()) {
            $employees = Employee::with('user')
                ->latest()
                ->paginate(10);
        } else {
            $locationIds = $user->locations()->pluck('locations.id');

            $employees = Employee::with('user')
                ->whereIn('location_id', $locationIds)
                ->latest()
                ->paginate(10);
        }

        return view('employees.index', compact('employees'));
    }

    // Create Employee Form
    public function create()
    {
        $this->checkPermission('employee_create');

        $roles = Role::all();
        $companies = Company::with('locations')->get();
        $departments = Department::all();

        $nextEmployeeCode = 'EMP' . ((Employee::withTrashed()->max('id') ?? 0) + 1);

        return view('employees.create', compact(
            'roles',
            'companies',
            'departments',
            'nextEmployeeCode'
        ));
    }

    // Save New Employee
    public function store(Request $request)
    {
        $this->checkPermission('employee_create');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'company_id' => 'required|exists:companies,id',
            'location_id' => 'required|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'role' => 'required|exists:roles,name,guard_name,web',
            'password' => 'required|string|min:8',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Location HR can create employees only in assigned locations
        $user = auth()->user();

        if ($user->hasRole('Human Resource') && !$this->isHeadOfficeHR()) {
            $assignedLocationIds = $user->locations()->pluck('locations.id');

            if (!$assignedLocationIds->contains((int) $validated['location_id'])) {
                abort(403, 'You cannot create employees in another location.');
            }
        }

        DB::transaction(function () use ($request, $validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            $user->assignRole($validated['role']);

            $profilePicture = null;

            if ($request->hasFile('profile_picture')) {
                $profilePicture = $request->file('profile_picture')
                    ->store('employee-profiles', 'public');
            }

            $employeeCode = 'EMP' . ((Employee::withTrashed()->max('id') ?? 0) + 1);

            Employee::create([
                'user_id' => $user->id,
                'company_id' => $validated['company_id'],
                'location_id' => $validated['location_id'],
                'department_id' => $validated['department_id'] ?? null,
                'employee_code' => $employeeCode,
                'phone' => $validated['phone'] ?? null,
                'designation' => $validated['designation'] ?? null,
                'joining_date' => $validated['joining_date'] ?? null,
                'role' => $validated['role'],
                'profile_picture' => $profilePicture,
            ]);
        });

        return redirect()->route('employees')
            ->with('success', 'Employee added successfully!');
    }

    // Edit Employee Form
    public function edit($id)
    {
        $this->checkPermission('employee_edit');

        $employee = Employee::with('user')->findOrFail($id);

        $this->checkEmployeeLocationAccess($employee);

        $roles = Role::all();
        $companies = Company::with('locations')->get();
        $departments = Department::all();

        return view('employees.edit', compact(
            'employee',
            'roles',
            'companies',
            'departments'
        ));
    }

    // Update Employee
    public function update(Request $request, $id)
    {
        $this->checkPermission('employee_edit');

        $employee = Employee::with('user')->findOrFail($id);

        $this->checkEmployeeLocationAccess($employee);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'company_id' => 'required|exists:companies,id',
            'location_id' => 'required|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'phone' => 'nullable|string|max:20',
            'designation' => 'nullable|string|max:255',
            'joining_date' => 'nullable|date',
            'role' => 'required|exists:roles,name,guard_name,web',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Location HR cannot move employee to another location
        $user = auth()->user();

        if ($user->hasRole('Human Resource') && !$this->isHeadOfficeHR()) {
            $assignedLocationIds = $user->locations()->pluck('locations.id');

            if (!$assignedLocationIds->contains((int) $validated['location_id'])) {
                abort(403, 'You cannot assign employees to another location.');
            }
        }

        $oldPicture = $employee->profile_picture;
        $newPicture = $oldPicture;

        if ($request->hasFile('profile_picture')) {
            $newPicture = $request->file('profile_picture')
                ->store('employee-profiles', 'public');
        }

        DB::transaction(function () use ($employee, $validated, $newPicture) {

            $employee->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $employee->user->syncRoles([$validated['role']]);

            $employee->update([
                'company_id' => $validated['company_id'],
                'location_id' => $validated['location_id'],
                'department_id' => $validated['department_id'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'designation' => $validated['designation'] ?? null,
                'joining_date' => $validated['joining_date'] ?? null,
                'role' => $validated['role'],
                'profile_picture' => $newPicture,
            ]);
        });

        if ($request->hasFile('profile_picture') && $oldPicture) {
            Storage::disk('public')->delete($oldPicture);
        }

        return redirect()->route('employees')
            ->with('success', 'Employee updated successfully!');
    }

    // View Employee
    public function show($id)
    {
        $this->checkPermission('employee_view');

        $employee = Employee::with([
            'user',
            'company',
            'location',
            'department'
        ])->findOrFail($id);

        $this->checkEmployeeLocationAccess($employee);

        return view('employees.show', compact('employee'));
    }

    // Delete Employee (Soft Delete)
    public function destroy($id)
    {
        $this->checkPermission('employee_delete');

        $employee = Employee::findOrFail($id);

        $this->checkEmployeeLocationAccess($employee);

        $employee->delete();

        return redirect()->route('employees')
            ->with('success', 'Employee deleted successfully!');
    }
}
