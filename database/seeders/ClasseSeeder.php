<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Classe;

class ClasseSeeder extends Seeder
{
    public function run(): void
    {
        $classes = [
            ['name' => '1ère Année', 'level' => 'Secondaire', 'capacity' => 30],
            ['name' => '2ème Année Sciences', 'level' => 'Secondaire', 'capacity' => 30],
            ['name' => '3ème Année Mathématiques', 'level' => 'Secondaire', 'capacity' => 25],
            ['name' => '3ème Année Sciences Expérimentales', 'level' => 'Secondaire', 'capacity' => 25],
            ['name' => '4ème Année Mathématiques', 'level' => 'Secondaire', 'capacity' => 25],
            ['name' => '4ème Année Sciences Expérimentales', 'level' => 'Secondaire', 'capacity' => 25],
        ];

        foreach ($classes as $classe) {
            Classe::create($classe);
        }
    }
}
