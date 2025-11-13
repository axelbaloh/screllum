<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::factory()->create([
            'role_id' => 1,
            'name' => 'admin',
        ]);

        Role::factory()->create([
            'role_id' => 2,
            'name' => 'membre',
        ]);

        Role::factory()->create([
            'role_id' => 3,
            'name' => 'commentateur',
        ]);
    }
}
