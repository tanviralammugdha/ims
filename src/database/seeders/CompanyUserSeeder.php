<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;

class CompanyUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin User', 'password' => Hash::make('password')]
        );

        // Create a Company
        $company = Company::firstOrCreate([
            'name' => 'TechNova Ltd',
            'user_id' => $admin->id,
            'db_name' => 'shop_technova_db'
        ]);

        // Attach Admin to Company
        $company->users()->syncWithoutDetaching([
            $admin->id => ['role' => 'admin', 'status' => 'approved']
        ]);

        // Create Normal Users
        $users = User::factory()->count(3)->create();

        foreach ($users as $user) {
            $company->users()->syncWithoutDetaching([
                $user->id => ['role' => 'member', 'status' => 'pending']
            ]);
        }

        echo "✅ Seeder complete: Admin + 3 users created.\n";
        echo "Admin login: admin@admin.com | password\n";
    }
}
