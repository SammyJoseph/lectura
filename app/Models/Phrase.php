<?php

namespace App\Models;

use Database\Factories\PhraseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $level
 * @property int $stage
 * @property string $text
 * @property string $emoji
 * @property bool $is_sensible
 * @property string|null $fun_feedback
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Phrase extends Model
{
    /** @use HasFactory<PhraseFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'level',
        'stage',
        'text',
        'emoji',
        'is_sensible',
        'fun_feedback',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'stage' => 'integer',
            'is_sensible' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
}
