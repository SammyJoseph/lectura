<?php

use App\Filament\Resources\Phrases\Pages\CreatePhrase;
use App\Filament\Resources\Phrases\Pages\EditPhrase;
use App\Filament\Resources\Phrases\Pages\ListPhrases;
use App\Livewire\GameScreen;
use App\Models\LevelConfiguration;
use App\Models\Phrase;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\Level3PhraseSeeder;
use Database\Seeders\LevelConfigurationSeeder;
use Livewire\Livewire;

test('level 3 phrase seeder creates 108 progressive phrases with sensible and silly entries', function () {
    $this->seed(Level3PhraseSeeder::class);

    expect(Phrase::where('level', 3)->where('is_active', true)->count())->toBe(108);

    foreach ([1, 2, 3] as $stage) {
        expect(Phrase::where('level', 3)->where('stage', $stage)->where('is_sensible', true)->count())->toBe(24);
        expect(Phrase::where('level', 3)->where('stage', $stage)->where('is_sensible', false)->count())->toBe(12);
    }

    expect(Phrase::where('level', 3)->where(function ($query) {
        $query->where('text', 'like', '%?%')
            ->orWhere('text', 'like', '%¿%')
            ->orWhere('text', 'like', '%!%')
            ->orWhere('text', 'like', '%¡%')
            ->orWhere('text', 'like', '%.%')
            ->orWhere('text', 'like', '%,%');
    })->count())->toBe(0);
    expect(Phrase::where('level', 3)->where('emoji', '')->count())->toBe(0);

    // Seeder must be idempotent
    $this->seed(Level3PhraseSeeder::class);
    expect(Phrase::where('level', 3)->count())->toBe(108);
});

test('selecting level 3 dispatches level-started with phrases payload', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $this->seed(Level3PhraseSeeder::class);

    $student = Student::create([
        'name' => 'Elena Frases',
        'slug' => 'elena-frases-'.uniqid(),
        'avatar' => '👧',
    ]);
    $student->setLevelUnlocked(3, true);

    Livewire::test(GameScreen::class, ['student' => $student])
        ->assertSee('Frases Mágicas')
        ->call('selectLevel', 3)
        ->assertSet('activeLevel', 3)
        ->assertDispatched('level-started', function ($name, $params) {
            $data = is_array($params) && isset($params[0]) && is_array($params[0]) ? $params[0] : $params;
            $phrases = $data['phrases'] ?? [];

            return ($data['level'] ?? null) === 3
                && is_array($phrases)
                && count($phrases) === 108
                && isset($phrases[0]['id'], $phrases[0]['text'], $phrases[0]['emoji'], $phrases[0]['stage'], $phrases[0]['is_sensible']);
        });
});

test('game screen renders level 3 containers and phrases dataset when active', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $this->seed(Level3PhraseSeeder::class);

    $student = Student::create([
        'name' => 'Tomás Lectura',
        'slug' => 'tomas-lectura-'.uniqid(),
        'avatar' => '👦',
    ]);
    $student->setLevelUnlocked(3, true);
    session(['active_level_'.$student->id => 3]);

    Livewire::test(GameScreen::class, ['student' => $student])
        ->assertSet('activeLevel', 3)
        ->assertSee('data-phrases=', false)
        ->assertSee('id="section-level3-read"', false)
        ->assertSee('id="section-level3-order"', false)
        ->assertSee('id="section-level3-sense"', false)
        ->assertSee('id="stage-badge"', false)
        ->assertSee('id="btn-sense-yes"', false)
        ->assertSee('id="btn-sense-no"', false);
});

test('reaching required stars in level 3 unlocks level 4', function () {
    LevelConfiguration::updateOrCreate(
        ['level' => 3],
        ['name' => 'Frases Mágicas', 'required_stars' => 3, 'is_active' => true]
    );

    $student = Student::create([
        'name' => 'Lucía Estrella',
        'slug' => 'lucia-estrella-'.uniqid(),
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

test('filament phrase resource lists tabs, creates, and edits phrases for admin', function () {
    $this->seed(Level3PhraseSeeder::class);
    $admin = User::factory()->create();

    $page = new ListPhrases;
    $tabs = $page->getTabs();

    expect($tabs)->toHaveKeys(['todas', 'etapa_1', 'etapa_2', 'etapa_3', 'locas']);
    expect((int) $tabs['todas']->getBadge())->toBe(108);
    expect((int) $tabs['etapa_1']->getBadge())->toBe(36);
    expect((int) $tabs['etapa_2']->getBadge())->toBe(36);
    expect((int) $tabs['etapa_3']->getBadge())->toBe(36);
    expect((int) $tabs['locas']->getBadge())->toBe(36);

    Livewire::actingAs($admin)
        ->test(ListPhrases::class)
        ->assertSuccessful();

    Livewire::actingAs($admin)
        ->test(CreatePhrase::class)
        ->fillForm([
            'stage' => 1,
            'text' => 'EL OSO COME MIEL',
            'emoji' => '🐻🍯',
            'is_sensible' => true,
            'fun_feedback' => '¡Muy bien! Al oso le encanta la miel.',
            'is_active' => true,
        ])
        ->call('create')
        ->assertHasNoErrors();

    $phrase = Phrase::where('text', 'EL OSO COME MIEL')->first();
    expect($phrase)->not->toBeNull();
    expect($phrase->level)->toBe(3);

    Livewire::actingAs($admin)
        ->test(EditPhrase::class, ['record' => $phrase->id])
        ->fillForm([
            'text' => 'EL OSO DUERME EN CASA',
            'is_sensible' => false,
        ])
        ->call('save')
        ->assertHasNoErrors();

    $phrase->refresh();
    expect($phrase->text)->toBe('EL OSO DUERME EN CASA');
    expect($phrase->is_sensible)->toBeFalse();
});
