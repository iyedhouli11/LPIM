<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Professeur;
use App\Models\ParentModel;
use App\Models\Eleve;
use App\Models\Classe;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $professeurRole = Role::where('slug', 'professeur')->first();
        $eleveRole = Role::where('slug', 'eleve')->first();
        $parentRole = Role::where('slug', 'parent')->first();

        $admin = User::create([
            'name' => 'Administrateur LPIM',
            'email' => 'admin@lpim.tn',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
            'phone' => '73500000',
            'address' => 'Monastir, Tunisie',
        ]);

        $prof1 = User::create([
            'name' => 'Ahmed Ben Ali',
            'email' => 'prof1@lpim.tn',
            'password' => Hash::make('password'),
            'role_id' => $professeurRole->id,
            'phone' => '73500001',
            'address' => 'Monastir',
        ]);

        Professeur::create([
            'user_id' => $prof1->id,
            'specialite' => 'Mathématiques',
            'date_embauche' => '2020-09-01',
        ]);

        $prof2 = User::create([
            'name' => 'Fatma Hadj',
            'email' => 'prof2@lpim.tn',
            'password' => Hash::make('password'),
            'role_id' => $professeurRole->id,
            'phone' => '73500002',
            'address' => 'Monastir',
        ]);

        Professeur::create([
            'user_id' => $prof2->id,
            'specialite' => 'Physique',
            'date_embauche' => '2019-09-01',
        ]);

        $parent1 = User::create([
            'name' => 'Mohamed Trabelsi',
            'email' => 'parent1@lpim.tn',
            'password' => Hash::make('password'),
            'role_id' => $parentRole->id,
            'phone' => '73500003',
            'address' => 'Monastir',
        ]);

        $parentModel = ParentModel::create([
            'user_id' => $parent1->id,
            'profession' => 'Ingénieur',
        ]);

        $classe = Classe::first();

        $eleve1 = User::create([
            'name' => 'Yasmine Trabelsi',
            'email' => 'eleve1@lpim.tn',
            'password' => Hash::make('password'),
            'role_id' => $eleveRole->id,
            'phone' => '73500004',
            'address' => 'Monastir',
        ]);

        Eleve::create([
            'user_id' => $eleve1->id,
            'classe_id' => $classe->id,
            'parent_id' => $parentModel->id,
            'matricule' => 'LPIM2024001',
            'date_naissance' => '2008-05-15',
            'lieu_naissance' => 'Monastir',
        ]);
    }
}
