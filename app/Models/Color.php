<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Color extends Model
{
    protected $fillable = [
        'hex',
        'hue',
    ];

    public function palettes(): BelongsToMany
    {
        return $this->belongsToMany(Palette::class);
    }
}
