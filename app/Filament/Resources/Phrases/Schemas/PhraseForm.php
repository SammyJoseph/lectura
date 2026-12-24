<?php

namespace App\Filament\Resources\Phrases\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PhraseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('stage')
                    ->label('Etapa de dificultad')
                    ->options([
                        1 => 'Etapa 1: Frases cortas (2–3 palabras)',
                        2 => 'Etapa 2: Oraciones simples (3–4 palabras)',
                        3 => 'Etapa 3: Oraciones completas (4–5+ palabras)',
                    ])
                    ->default(1)
                    ->required(),

                TextInput::make('text')
                    ->label('Frase u Oración')
                    ->placeholder('Ej: EL GATO TOMA LECHE')
                    ->required()
                    ->maxLength(255),

                TextInput::make('emoji')
                    ->label('Escena de Emojis')
                    ->placeholder('Ej: 🐱🥛')
                    ->required()
                    ->maxLength(32),

                Toggle::make('is_sensible')
                    ->label('¿Tiene sentido?')
                    ->helperText('Desactívalo para frases locas usadas en el desafío "¿Tiene sentido?".')
                    ->default(true),

                TextInput::make('fun_feedback')
                    ->label('Mensaje divertido al acertar (Opcional)')
                    ->placeholder('Ej: ¡Jaja! Los peces nadan, ¡no vuelan!')
                    ->maxLength(255),

                Toggle::make('is_active')
                    ->label('¿Activa en el juego?')
                    ->default(true),
            ]);
    }
}
