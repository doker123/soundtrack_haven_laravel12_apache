<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    
    private const ROLES = [
        ['name' => 'admin'],
        ['name' => 'user'],
    ];

    
    public function run(): void
    {
        $now = now();

        $rows = array_map(fn (array $role) => $role + [
            'created_at' => $now,
            'updated_at' => $now,
        ], self::ROLES);

        
        DB::table('roles')->upsert($rows, ['name'], ['updated_at']);
    }
}
