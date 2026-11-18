<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Location;
use Spatie\Permission\Models\Role;

class LocationAssignmentController extends Controller
{
    public function index()
    {
        // Fetch HR role dynamically from roles table
        $hrRole = Role::where('name', 'Human Resource')->first();

        $hrUsers = $hrRole
            ? User::role($hrRole->name)->with('locations.company')->get()
            : collect();

        $locations = Location::with('company')->get();

        return view('location-assignment.index', compact(
            'hrUsers',
            'locations'
        ));
    }
public function create(Request $request)
    {
        $hrRole = Role::where('name', 'Human Resource')->firstOrFail();

        $hrUsers = User::role($hrRole->name)->get();

        $locations = Location::with('company')->get();

        $selectedUser = null;

        if ($request->user_id) {
            $selectedUser = User::role($hrRole->name)
                ->with('locations')
                ->findOrFail($request->user_id);
        }

        return view('location-assignment.create', compact(
            'hrUsers',
            'locations',
            'selectedUser'
        ));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'location_ids' => 'required|array|min:1',
            'location_ids.*' => 'exists:locations,id',
        ]);

        $hrRole = Role::where('name', 'Human Resource')->firstOrFail();

        $hrUser = User::role($hrRole->name)
            ->findOrFail($validated['user_id']);

        $hrUser->locations()->sync($validated['location_ids']);

        return redirect()
            ->route('location-access.index')
            ->with('success', 'Locations assigned successfully!');
    }
    public function edit($id)
{
    $hrRole = Role::where('name', 'Human Resource')->firstOrFail();

    $hrUser = User::role($hrRole->name)
        ->with('locations')
        ->findOrFail($id);

    $locations =Location::with('company')->get();

    return view('location-assignment.edit', compact(
        'hrUser',
        'locations'
    ));
}
 public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'location_ids' => 'required|array|min:1',
            'location_ids.*' => 'required|exists:locations,id',
        ]);

        $hrRole = Role::where('name', 'Human Resource')->firstOrFail();

        $hrUser = User::role($hrRole->name)
            ->findOrFail($id);

        $hrUser->locations()->sync($validated['location_ids']);

        return redirect()
            ->route('location-access.index')
            ->with('success', 'HR location assignment updated successfully!');
    }
}