<?php

namespace App\Filament\Resources\Phrases;

use App\Filament\Resources\Phrases\Pages\CreatePhrase;
use App\Filament\Resources\Phrases\Pages\EditPhrase;
use App\Filament\Resources\Phrases\Pages\ListPhrases;
use App\Filament\Resources\Phrases\Schemas\PhraseForm;
use App\Filament\Resources\Phrases\Tables\PhrasesTable;
use App\Models\Phrase;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PhraseResource extends Resource
{
    protected static ?string $model = Phrase::class;

    protected static ?string $navigationLabel = 'Banco de Frases';

    protected static ?string $modelLabel = 'Frase';

    protected static ?string $pluralModelLabel = 'Frases';

    protected static string|UnitEnum|null $navigationGroup = 'Contenido del Juego';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleBottomCenterText;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return PhraseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PhrasesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPhrases::route('/'),
            'create' => CreatePhrase::route('/create'),
            'edit' => EditPhrase::route('/{record}/edit'),
        ];
    }
}
