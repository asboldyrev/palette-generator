<?php

use App\Http\Resources\PaletteResource;
use App\Models\Palette;
use Illuminate\Support\Facades\Route;

Route::post('palettes', function () {
    $palettes = Palette::with('colors')->latest()->paginate(18);
    return PaletteResource::collection($palettes);
});

Route::post('palettes/{palette}', function (Palette $palette) {
    $palette->load([
        'colors',
        'image' => fn($query) => $query->with([
            'palettes' => fn($query) => $query->where('id', '!=', $palette->id)->with('colors'),
        ]),
    ]);

    return PaletteResource::make($palette);
});

// Route::post('palettes', function () {
//     $palettes = Image::latest()->paginate(24);

//     return ImageResources::collection($palettes);
// });

// Route::post('palettes/{uuid}', function (string $uuid) {
//     $palette = Image::where('uuid', $uuid)->first();
//     return ImageResources::make($palette);
// });

// Route::post('palettes/store', function (Request $request) {
//     $palette = Image::create($request->all());

//     $palette->addMediaFromRequest('image')->toMediaCollection('default');

//     return ImageResources::make($palette);
// });
