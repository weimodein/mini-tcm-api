<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestRun extends Model
{
    //
    protected $fillable = [
        'status',
        'passed_count',
        'failed_count',
        'started_at',
        'finished_at',
    ];

    public function component(): BelongsTo
    {
        return $this->belongsTo(Component::class);
    }
}
