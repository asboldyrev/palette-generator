<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaletteVariantResource extends JsonResource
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
            'palette_data' => $this->palette_data,
            'image' => MediaResource::make($this->getMedia('default')->first()),
        ];
    }
}
