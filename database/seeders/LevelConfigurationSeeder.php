<?php

namespace Database\Seeders;

use App\Models\LevelConfiguration;
use Illuminate\Database\Seeder;

class LevelConfigurationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'level' => 1,
                'name' => 'Silabario Aventurero',
                'description' => 'Reconoce y practica el sonido de las sílabas simples con las vocales',
                'required_stars' => 100,
                'is_active' => true,
            ],
            [
                'level' => 2,
                'name' => 'Palabras Mágicas',
                'description' => 'Lee y arma tus primeras palabras con sílabas directas',
                'required_stars' => 100,
                'is_active' => true,
            ],
            [
                'level' => 3,
                'name' => 'Súper Palabras',
                'description' => 'Domina sílabas trabadas, compuestas y palabras más desafiantes',
                'required_stars' => 100,
                'is_active' => true,
            ],
            [
                'level' => 4,
                'name' => 'Frases Mágicas',
                'description' => 'Lee, ordena y descubre frases y oraciones cortas',
                'required_stars' => 100,
                'is_active' => true,
            ],
            [
                'level' => 5,
                'name' => 'Pequeños Lectores',
                'description' => 'Lee pequeños cuentos de 3 a 4 oraciones y demuestra lo que entendiste',
                'required_stars' => 100,
                'is_active' => true,
            ],
        ];

        foreach ($levels as $levelData) {
            LevelConfiguration::updateOrCreate(
                ['level' => $levelData['level']],
                $levelData
            );
        }
    }
}
