<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'location'  => $this->location,
            'longitude' => $this->longitude,
            'latitude'  => $this->latitude,
            'description' => $this->description ?? null,
            'menu'      => MenuResource::collection($this->menu),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at
        ];
    }
}
