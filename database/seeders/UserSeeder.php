<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Location;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $hrUsers = [
            // Head Office - 2 HR
            [
                'name' => 'Tannu mamnia',
                'email' => 'hr@company.com',
                'password' => 'hr@123',
                'employee_code' => 'EMP1',
                'location' => 'Head Office',
            ],
            [
                'name' => 'HR Head Office 2',
                'email' => 'hr.ho2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR002',
                'location' => 'Head Office',
            ],

            // Apex Manufacturing Plant - 2 HR
            [
                'name' => 'HR Apex Plant 1',
                'email' => 'hr.apex1@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR003',
                'location' => 'Apex Manufacturing Plant',
            ],
            [
                'name' => 'HR Apex Plant 2',
                'email' => 'hr.apex2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR004',
                'location' => 'Apex Manufacturing Plant',
            ],

            // Nova Plant North - 2 HR
            [
                'name' => 'HR Nova North 1',
                'email' => 'hr.north1@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR005',
                'location' => 'Nova Plant - North',
            ],
            [
                'name' => 'HR Nova North 2',
                'email' => 'hr.north2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR006',
                'location' => 'Nova Plant - North',
            ],

            // Nova Plant South - 2 HR
            [
                'name' => 'HR Nova South 1',
                'email' => 'hr.south1@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR007',
                'location' => 'Nova Plant - South',
            ],
            [
                'name' => 'HR Nova South 2',
                'email' => 'hr.south2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR008',
                'location' => 'Nova Plant - South',
            ],

            // Vertex Plant East - 2 HR
            [
                'name' => 'HR Vertex East 1',
                'email' => 'hr.east1@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR009',
                'location' => 'Vertex Plant - East',
            ],
            [
                'name' => 'HR Vertex East 2',
                'email' => 'hr.east2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR010',
                'location' => 'Vertex Plant - East',
            ],

            // Vertex Plant West - 2 HR
            [
                'name' => 'HR Vertex West 1',
                'email' => 'hr.west1@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR011',
                'location' => 'Vertex Plant - West',
            ],
            [
                'name' => 'HR Vertex West 2',
                'email' => 'hr.west2@company.com',
                'password' => 'hr@123',
                'employee_code' => 'HR012',
                'location' => 'Vertex Plant - West',
            ],
        ];

        foreach ($hrUsers as $data) {

            // Find location
            $location = Location::where(
                'name',
                $data['location']
            )->firstOrFail();

            // Create or update user
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                ]
            );

            // Assign Human Resource role
            $user->syncRoles(['Human Resource']);
         
if ($location->name === 'Head Office') {
    $user->givePermissionTo([
        'employee_view',
        'employee_create',
        'employee_edit',
        'employee_delete',
    ]);
}

            // Create or update employee profile
            Employee::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'employee_code' => $data['employee_code'],
                    'company_id' => $location->company_id,
                    'location_id' => $location->id,
                    'role' => 'Human Resource',
                    'employment_status' => 'active',
                ]
            );

            // Assign HR to location
            $user->locations()->syncWithoutDetaching([
                $location->id
            ]);
        }
    }
}
