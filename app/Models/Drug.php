<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Drug extends Model
{
    protected $fillable = [
        'slug',
        'trade_name',
        'barcode',
        'license_number',
        'pharmaceutical_form',
        'manufacturer',
        'prescription_type',
    ];

    public function prescriptionColor(): string
    {
        return config('drugs.prescription_colors.'.$this->prescription_type, 'slate');
    }

    protected static function booted(): void
    {
        static::creating(function (Drug $drug) {
            if (empty($drug->slug)) {
                $drug->slug = static::uniqueSlug($drug->trade_name);
            }
        });

        static::updating(function (Drug $drug) {
            if ($drug->isDirty('trade_name') && ! $drug->isDirty('slug')) {
                $drug->slug = static::uniqueSlug($drug->trade_name, $drug->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (static::query()
            ->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $original.'-'.$count++;
        }

        return $slug;
    }

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class);
    }

    public function prospectuses(): HasMany
    {
        return $this->hasMany(Prospectus::class);
    }

    public function prospectusForLocale(?string $locale = null): ?Prospectus
    {
        $locale = $locale ?? app()->getLocale();

        return $this->prospectuses()
            ->where('locale', $locale)
            ->where('status', 'published')
            ->first()
            ?? $this->prospectuses()
                ->where('locale', config('app.fallback_locale'))
                ->where('status', 'published')
                ->first();
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
