<?php

namespace App\Filament\Resources\Words\Pages;

use App\Filament\Resources\Words\WordResource;
use App\Models\LevelConfiguration;
use App\Models\Word;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListWords extends ListRecords
{
    protected static string $resource = WordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportJson')
                ->label('Exportar JSON')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn (): StreamedResponse => $this->exportWordsAsJson()),

            Action::make('importJson')
                ->label('Importar JSON')
                ->icon(Heroicon::OutlinedArrowUpTray)
                ->color('gray')
                ->modalHeading('Importar palabras desde JSON')
                ->modalDescription('Actualiza las palabras existentes y crea las nuevas según (nivel, palabra), sin eliminar las que no estén en el archivo.')
                ->modalSubmitActionLabel('Importar')
                ->schema([
                    FileUpload::make('file')
                        ->label('Archivo JSON')
                        ->acceptedFileTypes(['application/json', 'text/plain'])
                        ->rules(['extensions:json'])
                        ->maxSize(10240)
                        ->storeFiles(false)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->importWordsFromJson($data['file'] ?? null);
                }),

            CreateAction::make(),
        ];
    }

    protected function exportWordsAsJson(): StreamedResponse
    {
        $words = Word::query()
            ->orderBy('level')
            ->orderBy('id')
            ->get(['level', 'word', 'emoji', 'syllables', 'phonetic', 'is_active'])
            ->map(fn (Word $word): array => [
                'level' => $word->level,
                'word' => $word->word,
                'emoji' => $word->emoji,
                'syllables' => array_values($word->syllables),
                'phonetic' => $word->phonetic,
                'is_active' => $word->is_active,
            ])
            ->values()
            ->all();

        $json = json_encode(
            $words,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        $filename = 'palabras-'.now()->format('Y-m-d_His').'.json';

        return response()->streamDownload(
            function () use ($json): void {
                echo $json;
            },
            $filename,
            ['Content-Type' => 'application/json; charset=UTF-8']
        );
    }

    protected function importWordsFromJson(mixed $file): void
    {
        if (! $file instanceof UploadedFile) {
            Notification::make()
                ->title('No se pudo leer el archivo subido')
                ->danger()
                ->send();

            return;
        }

        $contents = $file->get();
        if (! is_string($contents) || trim($contents) === '') {
            Notification::make()
                ->title('El archivo JSON está vacío')
                ->danger()
                ->send();

            return;
        }

        $decoded = json_decode($contents, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded) || ! array_is_list($decoded)) {
            Notification::make()
                ->title('Formato JSON inválido')
                ->body('El archivo debe contener un arreglo JSON válido de palabras.')
                ->danger()
                ->send();

            return;
        }

        if ($decoded === []) {
            Notification::make()
                ->title('El archivo JSON no contiene palabras para importar')
                ->warning()
                ->send();

            return;
        }

        $created = 0;
        $updated = 0;
        $unchanged = 0;

        try {
            DB::transaction(function () use ($decoded, &$created, &$updated, &$unchanged): void {
                foreach ($decoded as $index => $item) {
                    $rowNumber = $index + 1;

                    if (! is_array($item)) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} no es un objeto válido.");
                    }

                    $level = $item['level'] ?? null;
                    if (! is_int($level) || $level < 1) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} debe tener un 'level' entero mayor o igual a 1.");
                    }

                    $wordText = isset($item['word']) && is_string($item['word']) ? trim($item['word']) : '';
                    if ($wordText === '') {
                        throw new InvalidArgumentException("El registro #{$rowNumber} debe tener un campo 'word' no vacío.");
                    }

                    $emoji = $item['emoji'] ?? null;
                    if ($emoji !== null && ! is_string($emoji)) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} tiene un campo 'emoji' inválido.");
                    }

                    $syllables = $item['syllables'] ?? null;
                    if (! is_array($syllables) || ! array_is_list($syllables)) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} debe tener un arreglo 'syllables'.");
                    }

                    $normalizedSyllables = [];
                    foreach ($syllables as $syllable) {
                        if (! is_string($syllable)) {
                            throw new InvalidArgumentException("El registro #{$rowNumber} contiene una sílaba no válida.");
                        }
                        $normalizedSyllables[] = $syllable;
                    }

                    $phonetic = $item['phonetic'] ?? null;
                    if ($phonetic !== null && ! is_string($phonetic)) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} tiene un campo 'phonetic' inválido.");
                    }

                    $isActive = $item['is_active'] ?? true;
                    if (! is_bool($isActive)) {
                        throw new InvalidArgumentException("El registro #{$rowNumber} tiene un campo 'is_active' inválido.");
                    }

                    $record = Word::query()->updateOrCreate(
                        [
                            'level' => $level,
                            'word' => $wordText,
                        ],
                        [
                            'emoji' => $emoji,
                            'syllables' => $normalizedSyllables,
                            'phonetic' => $phonetic,
                            'is_active' => $isActive,
                        ]
                    );

                    if ($record->wasRecentlyCreated) {
                        $created++;
                    } elseif ($record->wasChanged()) {
                        $updated++;
                    } else {
                        $unchanged++;
                    }
                }
            });
        } catch (InvalidArgumentException $e) {
            Notification::make()
                ->title('Importación cancelada')
                ->body($e->getMessage())
                ->danger()
                ->send();

            return;
        }

        Notification::make()
            ->title('Importación completada')
            ->body("Creadas: {$created} · Actualizadas: {$updated} · Sin cambios: {$unchanged}")
            ->success()
            ->send();
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getTabs(): array
    {
        $levels = LevelConfiguration::query()->orderBy('level')->get();

        $tabs = [];

        foreach ($levels as $level) {
            $count = Word::query()->where('level', $level->level)->count();

            $tabs['nivel_'.$level->level] = Tab::make("Nivel {$level->level}: {$level->name}")
                ->badge($count)
                ->badgeColor($count > 0 ? 'success' : 'gray')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('level', $level->level));
        }

        return $tabs;
    }
}
