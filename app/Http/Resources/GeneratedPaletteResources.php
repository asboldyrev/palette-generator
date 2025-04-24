<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GeneratedPaletteResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'variants' => PaletteVariantResource::collection($this->variants()->orderBy('algorithm_name')->get()),
            'default_image' => MediaResource::make($this->getMedia('default')->first()),
            'cleaned_image' => MediaResource::make($this->getMedia('cleaned')->first()),
        ];
    }
}
