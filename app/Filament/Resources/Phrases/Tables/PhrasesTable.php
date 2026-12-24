<?php

namespace App\Filament\Resources\Phrases\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class PhrasesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('emoji')
                    ->label('Escena')
                    ->size('xl'),

                TextColumn::make('text')
                    ->label('Frase u Oración')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('stage')
                    ->label('Etapa')
                    ->badge()
                    ->sortable()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'info',
                        2 => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn (int $state): string => 'Etapa '.$state),

                TextColumn::make('is_sensible')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Real' : 'Loca'),

                ToggleColumn::make('is_active')
                    ->label('Activa'),
            ])
            ->defaultSort('id', 'desc')
            ->filters([
                TernaryFilter::make('is_sensible')
                    ->label('Tipo de frase')
                    ->placeholder('Todas')
                    ->trueLabel('Con sentido (Reales)')
                    ->falseLabel('Locas (Absurdas)'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
