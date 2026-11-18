<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->get();

        return view('departments.index', compact('departments'));
    }
   
    public function create()
    {
        return view('departments.create');
    }

  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'department_code' => 'required|string|max:50|unique:departments,department_code',
        ]);

        Department::create($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Department added successfully!');
    }
}
