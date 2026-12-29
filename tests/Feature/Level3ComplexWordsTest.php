<?php

use App\Console\Commands\ManageSyllableAudiosCommand;
use App\Filament\Pages\SyllableAuditor;
use App\Livewire\GameScreen;
use App\Models\LevelConfiguration;
use App\Models\Student;
use App\Models\Word;
use Database\Seeders\Level2WordSeeder;
use Database\Seeders\Level3WordSeeder;
use Database\Seeders\LevelConfigurationSeeder;
use Database\Seeders\WordSeeder;
use Livewire\Livewire;

test('level 2 keeps direct syllables and tortuga while moving complex words to level 3', function () {
    $this->seed(Level2WordSeeder::class);
    $this->seed(Level3WordSeeder::class);

    expect(Word::where('level', 2)->where('is_active', true)->count())->toBeGreaterThanOrEqual(100);
    expect(Word::where('level', 2)->where('word', 'TORTUGA')->exists())->toBeTrue();

    foreach (['PALTA', 'MANZANA', 'DELFÍN', 'PUERTA'] as $movedWord) {
        expect(Word::where('level', 2)->where('word', $movedWord)->exists())->toBeFalse();
        expect(Word::where('level', 3)->where('word', $movedWord)->exists())->toBeTrue();
    }
});

test('level 3 seeds consonant blends and closed syllable words with at least two syllables', function () {
    $this->seed(Level3WordSeeder::class);

    $level3Words = Word::where('level', 3)->where('is_active', true)->get();
    expect($level3Words->count())->toBeGreaterThanOrEqual(120);

    foreach ($level3Words as $word) {
        expect(is_array($word->syllables))->toBeTrue();
        expect(count($word->syllables))->toBeGreaterThanOrEqual(2);
    }

    foreach (['TIGRE', 'LIBRO', 'NEGRO', 'FRESA', 'PLATO', 'GLOBO', 'ESTRELLA', 'DRAGÓN', 'SACOS', 'PALTA', 'MANZANA', 'DELFÍN'] as $expected) {
        expect(Word::where('level', 3)->where('word', $expected)->exists())->toBeTrue();
    }

    // Seeder must be idempotent
    $countBefore = $level3Words->count();
    $this->seed(Level3WordSeeder::class);
    expect(Word::where('level', 3)->count())->toBe($countBefore);
});

test('selecting level 3 dispatches level-started with super words payload', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $this->seed(Level3WordSeeder::class);

    $student = Student::create([
        'name' => 'Mateo Súper',
        'slug' => 'mateo-super-'.uniqid(),
        'avatar' => '👦',
    ]);
    $student->setLevelUnlocked(3, true);

    Livewire::test(GameScreen::class, ['student' => $student])
        ->assertSee('Súper Palabras')
        ->call('selectLevel', 3)
        ->assertSet('activeLevel', 3)
        ->assertDispatched('level-started', function ($name, $params) {
            $data = is_array($params) && isset($params[0]) && is_array($params[0]) ? $params[0] : $params;
            $words = $data['words'] ?? [];

            return ($data['level'] ?? null) === 3
                && is_array($words)
                && count($words) >= 120;
        });
});

test('reaching required stars in level 3 unlocks level 4', function () {
    LevelConfiguration::updateOrCreate(
        ['level' => 3],
        ['name' => 'Súper Palabras', 'required_stars' => 3, 'is_active' => true]
    );

    $student = Student::create([
        'name' => 'Sofía Trabadas',
        'slug' => 'sofia-trabadas-'.uniqid(),
        'avatar' => '👧',
    ]);
    $student->setLevelUnlocked(3, true);

    expect($student->isLevelUnlocked(4))->toBeFalse();

    $student->addStar(3);
    $student->addStar(3);
    expect($student->isLevelUnlocked(4))->toBeFalse();

    $result = $student->addStar(3);
    expect($result['unlockedNextLevel'])->toBeTrue();
    expect($result['nextLevel'])->toBe(4);
    expect($student->isLevelUnlocked(4))->toBeTrue();
});

test('audio command and syllable auditor include and filter level 3 syllables', function () {
    $this->seed(WordSeeder::class);

    $command = new ManageSyllableAudiosCommand;
    $syllables = $command->collectAllSyllables();

    foreach (['gre', 'bro', 'fre', 'cos', 'pal'] as $slug) {
        expect($syllables)->toHaveKey($slug);
        expect($syllables[$slug]['levels'])->toContain(3);
    }

    $auditor = new SyllableAuditor;
    $auditor->levelFilter = '3';
    $filtered = $auditor->getSyllablesData();

    expect($filtered)->toHaveKey('gre')
        ->and($filtered)->toHaveKey('bro')
        ->and($filtered)->toHaveKey('fre')
        ->and($filtered)->toHaveKey('cos')
        ->and($filtered)->toHaveKey('pal');
});
