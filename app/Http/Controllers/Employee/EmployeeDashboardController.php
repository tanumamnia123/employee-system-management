<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Employee;

class EmployeeDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $employee = Employee::with([
            'user',
            'company',
            'location',
            'department'
        ])
        ->where('user_id', $user->id)
        ->firstOrFail();

        return view('employees.dashboard', compact('employee'));
    }
}