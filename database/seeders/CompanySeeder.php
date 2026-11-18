<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Company;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::updateOrCreate(
            ['name' => 'Apex Industrial Group'],
            ['company_type' => 'parent']
        );

        Company::updateOrCreate(
            ['name' => 'Nova Engineering Pvt. Ltd.'],
            ['company_type' => 'subsidiary']
        );

        Company::updateOrCreate(
            ['name' => 'Vertex Components Pvt. Ltd.'],
            ['company_type' => 'subsidiary']
        );
    }
}
