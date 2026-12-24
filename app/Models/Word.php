<?php

namespace App\Models;

use Database\Factories\WordFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $level
 * @property string $word
 * @property string|null $emoji
 * @property array<int, string> $syllables
 * @property string|null $phonetic
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Word extends Model
{
    /** @use HasFactory<WordFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'level',
        'word',
        'emoji',
        'syllables',
        'phonetic',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'syllables' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
