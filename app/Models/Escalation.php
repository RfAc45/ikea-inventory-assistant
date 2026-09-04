<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escalation extends Model
{
    public const TYPE_AUTO   = 'R6_auto';
    public const TYPE_MANUAL = 'R7_manual';

    protected $fillable = [
        'type',
        'session_id',
        'reason',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
}
