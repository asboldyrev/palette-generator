<?php

use App\Http\Resources\GeneratedPaletteResources;
use App\Models\GeneratedPalette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('palettes', function () {
    $palettes = GeneratedPalette::latest()->paginate(24);

    return GeneratedPaletteResources::collection($palettes);
});

Route::post('palettes/{uuid}', function (string $uuid) {
    $palette = GeneratedPalette::where('uuid', $uuid)->first();
    return GeneratedPaletteResources::make($palette);
});

Route::post('palettes/store', function (Request $request) {
    $palette = GeneratedPalette::create($request->all());

    $palette->addMediaFromRequest('image')->toMediaCollection('default');

    return GeneratedPaletteResources::make($palette);
});
