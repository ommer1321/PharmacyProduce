<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Ingredient extends Model
{
    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        static::creating(function (Ingredient $ingredient) {
            if (empty($ingredient->slug)) {
                $ingredient->slug = Str::slug($ingredient->name);
            }
        });
    }

    public function drugs(): BelongsToMany
    {
        return $this->belongsToMany(Drug::class);
    }

    public static function syncFromString(string $names): array
    {
        $ids = [];
        foreach (array_filter(array_map('trim', explode(',', $names))) as $name) {
            $ingredient = static::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            $ids[] = $ingredient->id;
        }

        return $ids;
    }
}
