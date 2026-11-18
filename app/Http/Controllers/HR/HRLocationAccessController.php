<?php

namespace App\Http\Controllers\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Location;
use Illuminate\Http\Request;

class HRLocationAccessController extends Controller
{
    public function index()
    {
        $hrUsers = User::role('HR')->with('locations')->get();

        $locations = Location::with('company')->get();

        return view('hr.location-access', compact('hrUsers', 'locations'));
    }
}