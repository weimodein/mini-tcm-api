<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestCase extends Model
{
    /** @use HasFactory<\Database\Factories\TestCaseFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'steps',
        'expected_result',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
        ];
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Component::class);
    }
}
