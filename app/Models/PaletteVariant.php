<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class PaletteVariant extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'algorithm_name',
        'palette_data',
    ];

    protected $casts = [
        'palette_data' => 'array',
    ];

    public function generatedPalette()
    {
        return $this->belongsTo(GeneratedPalette::class);
    }
}
