<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicationReminder extends Model
{
    protected $fillable = [
        'user_id',
        'drug_id',
        'label',
        'dose',
        'remind_at',
        'days_of_week',
        'is_active',
        'last_notified_at',
    ];

    protected $casts = [
        'days_of_week' => 'array',
        'is_active' => 'boolean',
        'last_notified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function drug(): BelongsTo
    {
        return $this->belongsTo(Drug::class);
    }

    public function displayName(): string
    {
        return $this->drug?->trade_name ?? $this->label ?? __('reminders.unnamed');
    }
}
