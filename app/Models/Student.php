<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $access_token
 * @property string $avatar
 * @property string|null $parent_name
 * @property string|null $parent_phone
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, StudentLevelProgress> $levelProgress
 */
#[Fillable(['name', 'slug', 'access_token', 'avatar', 'parent_name', 'parent_phone', 'is_active'])]
class Student extends Model
{
    use HasFactory;

    /**
     * Cantidad de estrellas requeridas para desbloquear el siguiente nivel.
     * Puedes cambiar este valor (por ejemplo a 300) y se actualizará en todo el juego.
     */
    public const TARGET_STARS_PER_LEVEL = 100;

    /**
     * Cantidad total de niveles disponibles en la aplicación.
     */
    public const TOTAL_LEVELS = 5;

    protected static function booted(): void
    {
        static::creating(function (Student $student): void {
            if (empty($student->access_token)) {
                $student->access_token = Str::lower(Str::random(4));
            }
        });

        static::created(function (Student $student): void {
            $student->initializeLevels();
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return HasMany<StudentLevelProgress, $this>
     */
    public function levelProgress(): HasMany
    {
        return $this->hasMany(StudentLevelProgress::class);
    }

    /**
     * Initialize progress entries for levels 1 to TOTAL_LEVELS if they don't exist.
     */
    public function initializeLevels(): void
    {
        for ($level = 1; $level <= self::TOTAL_LEVELS; $level++) {
            $this->levelProgress()->firstOrCreate(
                ['level' => $level],
                [
                    'stars' => 0,
                    'is_unlocked' => ($level === 1),
                ]
            );
        }
    }

    /**
     * Get or create progress for a specific level.
     */
    public function getProgressForLevel(int $level): StudentLevelProgress
    {
        return $this->levelProgress()->firstOrCreate(
            ['level' => $level],
            [
                'stars' => 0,
                'is_unlocked' => ($level === 1),
            ]
        );
    }

    /**
     * Check if a specific level is unlocked for this student.
     */
    public function isLevelUnlocked(int $level): bool
    {
        return (bool) $this->getProgressForLevel($level)->is_unlocked;
    }

    /**
     * Manually set the unlocked state of a specific level for this student.
     */
    public function setLevelUnlocked(int $level, bool $unlocked): void
    {
        $this->getProgressForLevel($level)->update([
            'is_unlocked' => $unlocked,
        ]);
    }

    /**
     * Add a star for a given level, checking if the next level unlocks at target stars.
     *
     * @return array{stars: int, unlockedNextLevel: bool, nextLevel: int|null}
     */
    public function addStar(int $level): array
    {
        $progress = $this->getProgressForLevel($level);
        $progress->increment('stars');
        $progress->refresh();

        $unlockedNextLevel = false;
        $nextLevel = null;

        $targetStars = LevelConfiguration::getRequiredStarsForLevel($level, self::TARGET_STARS_PER_LEVEL);

        if ($progress->stars >= $targetStars && $level < self::TOTAL_LEVELS) {
            $nextLevel = $level + 1;
            $nextProgress = $this->getProgressForLevel($nextLevel);

            if (! $nextProgress->is_unlocked) {
                $nextProgress->update(['is_unlocked' => true]);
                $unlockedNextLevel = true;
            }

            if (! $progress->completed_at) {
                $progress->update(['completed_at' => now()]);
            }
        }

        return [
            'stars' => $progress->stars,
            'unlockedNextLevel' => $unlockedNextLevel,
            'nextLevel' => $nextLevel,
        ];
    }
}
