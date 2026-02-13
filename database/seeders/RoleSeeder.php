<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Administrateur', 'slug' => 'admin'],
            ['name' => 'Professeur', 'slug' => 'professeur'],
            ['name' => 'Élève', 'slug' => 'eleve'],
            ['name' => 'Parent', 'slug' => 'parent'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
