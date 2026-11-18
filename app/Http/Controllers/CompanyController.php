<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    public function index()
{
    $companies = Company::with('locations')->latest()->get();

    $parentExists = Company::where('company_type', 'parent')->exists();

    return view('companies.index', compact('companies', 'parentExists'));
}
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'company_type' => 'required|in:parent,subsidiary',

            'locations' => 'required|array|min:1',

            'locations.*' => 'required|string|max:255|distinct',
        ]);

        if (
            $validated['company_type'] === 'parent' &&
            Company::where('company_type', 'parent')->exists()
        ) {
            return back()
                ->withErrors([
                    'company_type' => 'Parent Company already exists.'
                ])
                ->withInput();
        }

        DB::transaction(function () use ($validated) {

            // Create Company
            $company = Company::create([
                'name' => $validated['name'],
                'company_type' => $validated['company_type'],
            ]);

            // Save all Locations under this Company
            foreach ($validated['locations'] as $locationName) {

                $company->locations()->create([
                    'name' => $locationName,
                ]);

            }

        });

        return redirect()
            ->route('companies.index')
            ->with('success', 'Company and locations added successfully!');
    }
}