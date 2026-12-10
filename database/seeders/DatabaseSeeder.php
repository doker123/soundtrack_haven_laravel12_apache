<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([RoleSeeder::class, StatusSeeder::class]);
        $this->createAdmin();
    }

    private function createAdmin(): void
        {
            $adminRole = Role::firstOrCreate(['name' => 'admin']);

            User::firstOrCreate(
                ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
                [
                    'name' => env('ADMIN_NAME', 'Admin'),
                    'password' =>(string) env('ADMIN_PASSWORD', 'change-me'),
                    'role_id' => Role::where('name', 'admin')->value('id'),
                ]
            );
        }
}
