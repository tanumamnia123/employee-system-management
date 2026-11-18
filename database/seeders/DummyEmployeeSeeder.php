<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Location;
use Spatie\Permission\Models\Role;

class DummyEmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $employeeRole = Role::where('name', 'Employee')
                ->where('guard_name', 'web')
                ->firstOrFail();

       
            $targets = [
                'Head Office' => 67,
                'Apex Manufacturing Plant' => 67,
                'Nova Plant - North' => 67,
                'Nova Plant - South' => 67,
                'Vertex Plant - East' => 66,
                'Vertex Plant - West' => 66,
            ];

            $designations = [
                'Executive',
                'Senior Executive',
                'Assistant Manager',
                'Officer',
                'Supervisor',
                'Accountant',
                'Engineer',
                'Technician',
            ];

            $faker = fake('en_IN');

            $maxCode = Employee::withTrashed()
                ->pluck('employee_code')
                ->map(function ($code) {
                    return (int) preg_replace('/\D/', '', $code);
                })
                ->max() ?? 0;

            $codeNumber = $maxCode + 1;
            $emailNumber = 1;

            foreach ($targets as $locationName => $targetCount) {

                // Find location using its name
                $location = Location::where('name', $locationName)
                    ->firstOrFail();

                $existingCount = Employee::where(
                    'location_id',
                    $location->id
                )->count();

                $remaining = max(0, $targetCount - $existingCount);

                for ($i = 0; $i < $remaining; $i++) {

                    $email = 'dummy.employee'
                        . str_pad($emailNumber, 3, '0', STR_PAD_LEFT)
                        . '@eis.test';

                    while (User::where('email', $email)->exists()) {
                        $emailNumber++;

                        $email = 'dummy.employee'
                            . str_pad($emailNumber, 3, '0', STR_PAD_LEFT)
                            . '@eis.test';
                    }

                    $user = User::create([
                        'name' => $faker->name(),
                        'email' => $email,
                        'password' => Hash::make('Employee@123'),
                    ]);

                    $user->assignRole($employeeRole);

                    Employee::create([
                        'user_id' => $user->id,
                        'company_id' => $location->company_id,
                        'location_id' => $location->id,
                        'employee_code' => 'EMP' . $codeNumber,
                        'phone' => $faker->numerify('98########'),
                        'designation' => $faker->randomElement($designations),
                        'joining_date' => $faker->dateTimeBetween(
                            '-5 years',
                            'now'
                        )->format('Y-m-d'),
                        'role' => 'Employee',
                        'employment_status' => 'active',
                    ]);

                    $codeNumber++;
                    $emailNumber++;
                }
            }
        });

        $this->command->info('Dummy employee data created successfully!');
    }
}
