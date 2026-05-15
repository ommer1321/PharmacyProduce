<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProspectusSection extends Model
{
    protected $fillable = [
        'prospectus_id',
        'section_key',
        'content',
        'sort_order',
    ];

    public function prospectus(): BelongsTo
    {
        return $this->belongsTo(Prospectus::class);
    }
}
