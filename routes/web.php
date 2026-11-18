<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HR\DashboardController;
use App\Http\Controllers\Employee\EmployeeController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\LocationAssignmentController;



//  LOGIN


Route::get('/', [AuthController::class, 'showLogin'])
    ->name('show.login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

Route::middleware(['auth'])->group(function () {

// HUMAN RESOURCE
  Route::middleware(['rolecheck:Human Resource'])->group(function () {

        // HR Dashboard
        Route::get('/hr/dashboard', [DashboardController::class, 'index'])
            ->name('hr.dashboard');
// ROLE MANAGEMENT

        Route::get('/roles', [RoleController::class, 'index'])
            ->name('roles.index');

        Route::get('/roles/create', [RoleController::class, 'create'])
            ->name('roles.create');

        Route::post('/roles/store', [RoleController::class, 'store'])
            ->name('roles.store');

        Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])
            ->name('roles.edit');

        Route::put('/roles/{id}', [RoleController::class, 'update'])
            ->name('roles.update');


        // PERMISSIONS

        Route::get('/permissions', [RolePermissionController::class, 'index'])
            ->name('permissions.index');

        Route::post('/permissions/store', [RolePermissionController::class, 'storePermission'])
            ->name('permissions.store');

        Route::post('/role-permissions/assign', [RolePermissionController::class, 'assignPermissions'])
            ->name('role-permissions.assign');

        Route::post('/permissions/user-assign', [RolePermissionController::class, 'assignUserPermissions'])
            ->name('permissions.user.assign');


        // DEPARTMENTS

        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments.index');

        Route::get('/departments/create', [DepartmentController::class, 'create'])
            ->name('departments.create');

        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');


        // EMPLOYEE MANAGEMENT

        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees');

        Route::get('/employees/create', [EmployeeController::class, 'create'])
            ->name('employees.create');

        Route::post('/employees/store', [EmployeeController::class, 'store'])
            ->name('employees.store');

        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])
            ->name('employees.edit');

        Route::put('/employees/{id}', [EmployeeController::class, 'update'])
            ->name('employees.update');

        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy'])
            ->name('employees.destroy');

        Route::get('/employees/{id}/view', [EmployeeController::class, 'show'])
            ->name('employees.show');


        // COMPANIES

        Route::get('/companies', [CompanyController::class, 'index'])
            ->name('companies.index');

        Route::post('/companies/store', [CompanyController::class, 'store'])
            ->name('companies.store');


        // LOCATIONS

        Route::get('/locations', [LocationController::class, 'index'])
            ->name('locations.index');

        Route::post('/locations', [LocationController::class, 'store'])
            ->name('locations.store');


        // LOCATION ASSIGNMENT

        Route::get('/location-assignment', [LocationAssignmentController::class, 'index'])
            ->name('location-access.index');

        Route::get('/location-assignment/create', [LocationAssignmentController::class, 'create'])
            ->name('location-access.create');

        Route::post('/location-assignment', [LocationAssignmentController::class, 'store'])
            ->name('location-access.store');

        Route::get('/location-assignment/{user}/edit', [LocationAssignmentController::class, 'edit'])
            ->name('location-access.edit');

        Route::put('/location-assignment/{user}', [LocationAssignmentController::class, 'update'])
            ->name('location-access.update');

    });


    
    // MANAGER  ROUTES
   

    Route::middleware(['rolecheck:Manager'])->group(function () {

        Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])
            ->name('manager.dashboard');

    });


   
    // EMPLOYEE  ROUTES
  

    Route::middleware(['rolecheck:Employee'])->group(function () {

        Route::get('/employee/dashboard', [EmployeeDashboardController::class, 'index'])
            ->name('employee.dashboard');

    });


    
    // LOGOUT 
   

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
