<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaletteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'version' => $this->algorithm_name,
            'colors' => ColorResource::collection($this->colors),
            'image' => MediaResource::make($this->getMedia('default')->first()),
        ];
    }
}
