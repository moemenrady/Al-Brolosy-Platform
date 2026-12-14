<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopAchieverVote extends Model
{
    protected $fillable = [
        'employee_id',
        'department',
        'device_token',
        'device_fingerprint',
        'ip_address',
        'user_agent',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(TopAchieverEmployee::class, 'employee_id');
    }
}
