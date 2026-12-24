<?php

use App\Filament\Resources\Words\Pages\ListWords;
use App\Models\User;
use App\Models\Word;
use Database\Seeders\LevelConfigurationSeeder;
use Illuminate\Http\UploadedFile;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\StreamedResponse;

test('admin can see export and import json buttons on words list page', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->get('/admin/words')
        ->assertSuccessful()
        ->assertSee('Exportar JSON')
        ->assertSee('Importar JSON');
});

test('export json includes all words from all levels without ids or timestamps', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $admin = User::factory()->create();

    Word::query()->create([
        'level' => 1,
        'word' => 'ÑA',
        'emoji' => null,
        'syllables' => ['ÑA'],
        'phonetic' => 'ña',
        'is_active' => true,
    ]);

    Word::query()->create([
        'level' => 2,
        'word' => 'GATO',
        'emoji' => '🐱',
        'syllables' => ['GA', 'TO'],
        'phonetic' => 'gato',
        'is_active' => false,
    ]);

    Livewire::actingAs($admin)
        ->test(ListWords::class)
        ->callAction('exportJson')
        ->assertFileDownloaded();

    $response = (new class extends ListWords
    {
        public function runExport(): StreamedResponse
        {
            return $this->exportWordsAsJson();
        }
    })->runExport();

    ob_start();
    $response->sendContent();
    $content = (string) ob_get_clean();

    $data = json_decode($content, true);

    expect($data)->toBe([
        [
            'level' => 1,
            'word' => 'ÑA',
            'emoji' => null,
            'syllables' => ['ÑA'],
            'phonetic' => 'ña',
            'is_active' => true,
        ],
        [
            'level' => 2,
            'word' => 'GATO',
            'emoji' => '🐱',
            'syllables' => ['GA', 'TO'],
            'phonetic' => 'gato',
            'is_active' => false,
        ],
    ]);
});

test('import json upserts words by level and word without deleting existing records', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $admin = User::factory()->create();

    // Existing record that will be updated
    Word::query()->create([
        'level' => 2,
        'word' => 'GATO',
        'emoji' => '🐈',
        'syllables' => ['GA', 'TO'],
        'phonetic' => 'gato',
        'is_active' => true,
    ]);

    // Existing record that will remain unchanged
    Word::query()->create([
        'level' => 1,
        'word' => 'BA',
        'emoji' => null,
        'syllables' => ['BA'],
        'phonetic' => 'ba',
        'is_active' => true,
    ]);

    // Existing record absent from JSON that must NOT be deleted
    Word::query()->create([
        'level' => 2,
        'word' => 'PERRO',
        'emoji' => '🐶',
        'syllables' => ['PE', 'RRO'],
        'phonetic' => 'perro',
        'is_active' => true,
    ]);

    $payload = json_encode([
        [
            'level' => 2,
            'word' => 'GATO',
            'emoji' => '🐱',
            'syllables' => ['GA', 'TO'],
            'phonetic' => 'ga-to',
            'is_active' => false,
        ],
        [
            'level' => 1,
            'word' => 'BA',
            'emoji' => null,
            'syllables' => ['BA'],
            'phonetic' => 'ba',
            'is_active' => true,
        ],
        [
            'level' => 2,
            'word' => 'LORO',
            'emoji' => '🦜',
            'syllables' => ['LO', 'RO'],
            'phonetic' => 'loro',
            'is_active' => true,
        ],
    ], JSON_UNESCAPED_UNICODE);

    $file = UploadedFile::fake()->createWithContent('palabras.json', (string) $payload);

    Livewire::actingAs($admin)
        ->test(ListWords::class)
        ->callAction('importJson', [
            'file' => $file,
        ])
        ->assertHasNoActionErrors()
        ->assertNotified('Importación completada');

    expect(Word::query()->count())->toBe(4);

    $gato = Word::query()->where('level', 2)->where('word', 'GATO')->firstOrFail();
    expect($gato->emoji)->toBe('🐱')
        ->and($gato->phonetic)->toBe('ga-to')
        ->and($gato->is_active)->toBeFalse();

    $loro = Word::query()->where('level', 2)->where('word', 'LORO')->firstOrFail();
    expect($loro->emoji)->toBe('🦜')
        ->and($loro->syllables)->toBe(['LO', 'RO'])
        ->and($loro->is_active)->toBeTrue();

    expect(Word::query()->where('level', 2)->where('word', 'PERRO')->exists())->toBeTrue();
});

test('import json rolls back everything when any record is invalid', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $admin = User::factory()->create();

    $payload = json_encode([
        [
            'level' => 2,
            'word' => 'SAPO',
            'emoji' => '🐸',
            'syllables' => ['SA', 'PO'],
            'phonetic' => 'sapo',
            'is_active' => true,
        ],
        [
            'level' => 0,
            'word' => 'INVALIDA',
            'emoji' => null,
            'syllables' => ['IN'],
            'phonetic' => null,
            'is_active' => true,
        ],
    ]);

    $file = UploadedFile::fake()->createWithContent('invalid.json', (string) $payload);

    Livewire::actingAs($admin)
        ->test(ListWords::class)
        ->callAction('importJson', [
            'file' => $file,
        ])
        ->assertHasNoActionErrors()
        ->assertNotified('Importación cancelada');

    expect(Word::query()->count())->toBe(0);
});

test('import json rejects malformed json', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $admin = User::factory()->create();

    $file = UploadedFile::fake()->createWithContent('broken.json', '{not valid json');

    Livewire::actingAs($admin)
        ->test(ListWords::class)
        ->callAction('importJson', [
            'file' => $file,
        ])
        ->assertHasNoActionErrors()
        ->assertNotified('Formato JSON inválido');

    expect(Word::query()->count())->toBe(0);
});
