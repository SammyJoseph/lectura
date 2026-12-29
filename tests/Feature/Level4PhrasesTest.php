<?php

use App\Filament\Resources\Phrases\Pages\CreatePhrase;
use App\Filament\Resources\Phrases\Pages\EditPhrase;
use App\Filament\Resources\Phrases\Pages\ListPhrases;
use App\Livewire\GameScreen;
use App\Models\LevelConfiguration;
use App\Models\Phrase;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\Level4PhraseSeeder;
use Database\Seeders\LevelConfigurationSeeder;
use Livewire\Livewire;

test('level 4 phrase seeder creates 108 progressive phrases without punctuation', function () {
    $this->seed(Level4PhraseSeeder::class);

    expect(Phrase::where('level', 4)->where('is_active', true)->count())->toBe(108);

    foreach ([1, 2, 3] as $stage) {
        expect(Phrase::where('level', 4)->where('stage', $stage)->where('is_sensible', true)->count())->toBe(24);
        expect(Phrase::where('level', 4)->where('stage', $stage)->where('is_sensible', false)->count())->toBe(12);
    }

    expect(Phrase::where('level', 4)->where(function ($query) {
        $query->where('text', 'like', '%?%')
            ->orWhere('text', 'like', '%¿%')
            ->orWhere('text', 'like', '%!%')
            ->orWhere('text', 'like', '%¡%')
            ->orWhere('text', 'like', '%.%')
            ->orWhere('text', 'like', '%,%');
    })->count())->toBe(0);
    expect(Phrase::where('level', 4)->where('emoji', '')->count())->toBe(0);

    // Seeder must be idempotent
    $this->seed(Level4PhraseSeeder::class);
    expect(Phrase::where('level', 4)->count())->toBe(108);
});

test('selecting level 4 dispatches level-started with phrases payload', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $this->seed(Level4PhraseSeeder::class);

    $student = Student::create([
        'name' => 'Elena Frases',
        'slug' => 'elena-frases-'.uniqid(),
        'avatar' => '👧',
    ]);
    $student->setLevelUnlocked(4, true);

    Livewire::test(GameScreen::class, ['student' => $student])
        ->assertSee('Frases Mágicas')
        ->call('selectLevel', 4)
        ->assertSet('activeLevel', 4)
        ->assertDispatched('level-started', function ($name, $params) {
            $data = is_array($params) && isset($params[0]) && is_array($params[0]) ? $params[0] : $params;
            $phrases = $data['phrases'] ?? [];

            return ($data['level'] ?? null) === 4
                && is_array($phrases)
                && count($phrases) === 108
                && isset($phrases[0]['id'], $phrases[0]['text'], $phrases[0]['emoji'], $phrases[0]['stage'], $phrases[0]['is_sensible']);
        });
});

test('game screen renders level 4 phrase containers and level 5 coming soon section', function () {
    $this->seed(LevelConfigurationSeeder::class);
    $this->seed(Level4PhraseSeeder::class);

    $student = Student::create([
        'name' => 'Tomás Lectura',
        'slug' => 'tomas-lectura-'.uniqid(),
        'avatar' => '👦',
    ]);
    $student->setLevelUnlocked(4, true);
    session(['active_level_'.$student->id => 4]);

    Livewire::test(GameScreen::class, ['student' => $student])
        ->assertSet('activeLevel', 4)
        ->assertSee('data-phrases=', false)
        ->assertSee('id="section-phrases-read"', false)
        ->assertSee('id="section-phrases-order"', false)
        ->assertSee('id="section-phrases-sense"', false)
        ->assertSee('id="section-coming-soon"', false)
        ->assertSee('id="stage-badge"', false)
        ->assertSee('id="btn-sense-yes"', false)
        ->assertSee('id="btn-sense-no"', false);
});

test('reaching required stars in level 4 unlocks level 5', function () {
    LevelConfiguration::updateOrCreate(
        ['level' => 4],
        ['name' => 'Frases Mágicas', 'required_stars' => 3, 'is_active' => true]
    );

    $student = Student::create([
        'name' => 'Lucía Estrella',
        'slug' => 'lucia-estrella-'.uniqid(),
        'avatar' => '👧',
    ]);
    $student->setLevelUnlocked(4, true);

    expect($student->isLevelUnlocked(5))->toBeFalse();

    $student->addStar(4);
    $student->addStar(4);
    expect($student->isLevelUnlocked(5))->toBeFalse();

    $result = $student->addStar(4);
    expect($result['unlockedNextLevel'])->toBeTrue();
    expect($result['nextLevel'])->toBe(5);
    expect($student->isLevelUnlocked(5))->toBeTrue();
});

test('filament phrase resource lists tabs, creates, and edits level 4 phrases for admin', function () {
    $this->seed(Level4PhraseSeeder::class);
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
    expect($phrase->level)->toBe(4);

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
