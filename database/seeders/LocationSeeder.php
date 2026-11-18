<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        // Parent Company
        $apex = Company::where('name', 'Apex Industrial Group')->firstOrFail();

        Location::updateOrCreate(
            ['company_id' => $apex->id, 'name' => 'Head Office']
        );

        Location::updateOrCreate(
            ['company_id' => $apex->id, 'name' => 'Apex Manufacturing Plant']
        );

        // First Subsidiary
        $nova = Company::where('name', 'Nova Engineering Pvt. Ltd.')->firstOrFail();

        Location::updateOrCreate(
            ['company_id' => $nova->id, 'name' => 'Nova Plant - North']
        );

        Location::updateOrCreate(
            ['company_id' => $nova->id, 'name' => 'Nova Plant - South']
        );

        // Second Subsidiary
        $vertex = Company::where('name', 'Vertex Components Pvt. Ltd.')->firstOrFail();

        Location::updateOrCreate(
            ['company_id' => $vertex->id, 'name' => 'Vertex Plant - East']
        );

        Location::updateOrCreate(
            ['company_id' => $vertex->id, 'name' => 'Vertex Plant - West']
        );
    }
}
