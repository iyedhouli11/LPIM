<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matiere;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        $matieres = [
            ['name' => 'Mathématiques', 'code' => 'MATH', 'coefficient' => 4, 'description' => 'Mathématiques générales'],
            ['name' => 'Physique', 'code' => 'PHYS', 'coefficient' => 3, 'description' => 'Physique et chimie'],
            ['name' => 'Sciences SVT', 'code' => 'SVT', 'coefficient' => 3, 'description' => 'Sciences de la vie et de la terre'],
            ['name' => 'Français', 'code' => 'FR', 'coefficient' => 2, 'description' => 'Langue française'],
            ['name' => 'Arabe', 'code' => 'AR', 'coefficient' => 2, 'description' => 'Langue arabe'],
            ['name' => 'Anglais', 'code' => 'EN', 'coefficient' => 2, 'description' => 'Langue anglaise'],
            ['name' => 'Informatique', 'code' => 'INFO', 'coefficient' => 2, 'description' => 'Informatique et programmation'],
            ['name' => 'Histoire-Géographie', 'code' => 'HG', 'coefficient' => 2, 'description' => 'Histoire et géographie'],
            ['name' => 'Philosophie', 'code' => 'PHILO', 'coefficient' => 2, 'description' => 'Philosophie'],
            ['name' => 'Sport', 'code' => 'SPORT', 'coefficient' => 1, 'description' => 'Éducation physique'],
        ];

        foreach ($matieres as $matiere) {
            Matiere::create($matiere);
        }
    }
}
