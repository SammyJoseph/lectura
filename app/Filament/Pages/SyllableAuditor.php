<?php

namespace App\Filament\Pages;

use App\Console\Commands\ManageSyllableAudiosCommand;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use UnitEnum;

class SyllableAuditor extends Page
{
    use WithFileUploads;

    protected static ?string $navigationLabel = 'Auditoría de Sílabas';

    protected static ?string $title = 'Auditoría y Silabario de Audio';

    protected static string|UnitEnum|null $navigationGroup = 'Contenido del Juego';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSpeakerWave;

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.syllable-auditor';

    public string $search = '';

    public string $levelFilter = 'all'; // all, 1, 2, 3

    public string $statusFilter = 'all'; // all, ok, suspicious, missing

    public ?string $editingSlug = null;

    public string $editingPhonetic = '';

    public $audioUpload;

    public function startEdit(string $slug, string $currentPhonetic): void
    {
        $this->editingSlug = $slug;
        $this->editingPhonetic = $currentPhonetic;
    }

    public function cancelEdit(): void
    {
        $this->editingSlug = null;
        $this->editingPhonetic = '';
    }

    public function saveAndRegenerate(string $slug): void
    {
        $phonetic = trim($this->editingPhonetic);
        if ($phonetic === '') {
            Notification::make()
                ->title('La fonética no puede estar vacía')
                ->warning()
                ->send();

            return;
        }

        $cmd = new ManageSyllableAudiosCommand;
        $success = $cmd->generateSingleAudio($slug, $phonetic);

        if ($success) {
            $this->editingSlug = null;
            $this->editingPhonetic = '';
            Notification::make()
                ->title("Audio regenerado con éxito para '{$slug}'")
                ->body("Texto fonético sintetizado: \"{$phonetic}\"")
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title("Error al regenerar el audio de '{$slug}'")
                ->danger()
                ->send();
        }
    }

    public function regenerateWithDefault(string $slug): void
    {
        $cmd = new ManageSyllableAudiosCommand;
        $phonetic = $cmd->resolvePhonetic($slug, null);
        $success = $cmd->generateSingleAudio($slug, $phonetic);

        if ($success) {
            Notification::make()
                ->title("Audio restaurado con éxito para '{$slug}'")
                ->body("Fonética predeterminada: \"{$phonetic}\"")
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title("No se pudo restaurar el audio de '{$slug}'")
                ->danger()
                ->send();
        }
    }

    public function uploadCustomAudio(string $slug): void
    {
        $this->validate([
            'audioUpload' => 'required|file|mimes:mp3,audio/mpeg,audio/mp3|max:3072',
        ], [
            'audioUpload.required' => 'Debes seleccionar un archivo de audio MP3.',
            'audioUpload.mimes' => 'El archivo debe ser un formato MP3 válido.',
            'audioUpload.max' => 'El archivo no debe superar los 3 MB.',
        ]);

        $audioDir = public_path('audio/syllables');
        File::ensureDirectoryExists($audioDir);
        $destination = $audioDir.DIRECTORY_SEPARATOR.$slug.'.mp3';

        if ($this->audioUpload) {
            $this->audioUpload->storeAs('audio/syllables', $slug.'.mp3', 'public');
            // Asegurar que también se copie a public_path si storage difiere
            $storedPath = storage_path('app/public/audio/syllables/'.$slug.'.mp3');
            if (File::exists($storedPath)) {
                File::copy($storedPath, $destination);
            }

            $cmd = new ManageSyllableAudiosCommand;
            $cmd->updateManifest($audioDir);

            $this->audioUpload = null;
            Notification::make()
                ->title("Audio personalizado guardado para '{$slug}'")
                ->success()
                ->send();
        }
    }

    /**
     * @return array<string, array{slug: string, original: string, phonetic: string, levels: array<int>, words: array<string>, has_audio: bool, size_bytes: int, size_formatted: string, is_suspicious: bool, audio_url: string}>
     */
    public function getSyllablesData(): array
    {
        $cmd = new ManageSyllableAudiosCommand;
        $all = $cmd->collectAllSyllables();
        $audioDir = public_path('audio/syllables');

        $result = [];
        $searchQuery = Str::lower(trim($this->search));

        foreach ($all as $slug => $item) {
            // Filtro por nivel
            if ($this->levelFilter === '1' && ! in_array(1, $item['levels'], true)) {
                continue;
            }
            if ($this->levelFilter === '2' && ! in_array(2, $item['levels'], true)) {
                continue;
            }
            if ($this->levelFilter === '3' && ! in_array(3, $item['levels'], true)) {
                continue;
            }

            // Filtro por búsqueda
            if ($searchQuery !== '') {
                $matchesSlug = str_contains($slug, $searchQuery);
                $matchesOriginal = str_contains(Str::lower($item['original']), $searchQuery);
                $matchesPhonetic = str_contains(Str::lower($item['phonetic']), $searchQuery);
                $matchesWords = false;
                foreach ($item['words'] as $w) {
                    if (str_contains(Str::lower($w), $searchQuery)) {
                        $matchesWords = true;
                        break;
                    }
                }
                if (! $matchesSlug && ! $matchesOriginal && ! $matchesPhonetic && ! $matchesWords) {
                    continue;
                }
            }

            $filePath = $audioDir.DIRECTORY_SEPARATOR.$slug.'.mp3';
            $hasAudio = File::exists($filePath) && File::size($filePath) > 0;
            $sizeBytes = $hasAudio ? File::size($filePath) : 0;
            $isSuspicious = $hasAudio && $sizeBytes > 8500;

            // Filtro por estado
            if ($this->statusFilter === 'missing' && $hasAudio) {
                continue;
            }
            if ($this->statusFilter === 'suspicious' && ! $isSuspicious) {
                continue;
            }
            if ($this->statusFilter === 'ok' && (! $hasAudio || $isSuspicious)) {
                continue;
            }

            $sizeFormatted = $hasAudio ? round($sizeBytes / 1024, 1).' KB' : 'Faltante';

            $result[$slug] = [
                'slug' => $slug,
                'original' => $item['original'],
                'phonetic' => $item['phonetic'],
                'levels' => $item['levels'],
                'words' => $item['words'],
                'has_audio' => $hasAudio,
                'size_bytes' => $sizeBytes,
                'size_formatted' => $sizeFormatted,
                'is_suspicious' => $isSuspicious,
                'audio_url' => asset("audio/syllables/{$slug}.mp3").'?v='.filemtime($filePath ?: public_path('audio/syllables')),
            ];
        }

        return $result;
    }
}
