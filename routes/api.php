<?php

use App\Http\Resources\ImageResources;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('palettes', function () {
    $palettes = Image::latest()->paginate(24);

    return ImageResources::collection($palettes);
});

Route::post('palettes/{uuid}', function (string $uuid) {
    $palette = Image::where('uuid', $uuid)->first();
    return ImageResources::make($palette);
});

Route::post('palettes/store', function (Request $request) {
    $palette = Image::create($request->all());

    $palette->addMediaFromRequest('image')->toMediaCollection('default');

    return ImageResources::make($palette);
});
