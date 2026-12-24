<?php

namespace Database\Factories;

use App\Models\Phrase;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phrase>
 */
class PhraseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'level' => 3,
            'stage' => 1,
            'text' => 'EL GATO NEGRO',
            'emoji' => '🐱⚫',
            'is_sensible' => true,
            'fun_feedback' => '¡Muy bien! Eso sí tiene sentido.',
            'is_active' => true,
        ];
    }
}
