<?php

namespace App\Http\Resources;

use App\Models\EventSession;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Representación PÚBLICA de una sesión en la API REST.
 * Solo se publican los datos que necesita el programa (AC6):
 * nunca account_id, event_id interno, is_published ni marcas de tiempo.
 *
 * @mixin EventSession
 */
class PublicSessionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'starts_at' => $this->starts_at->toIso8601String(),
            'ends_at' => $this->ends_at->toIso8601String(),
            'room' => $this->room,
            'capacity' => $this->capacity,
        ];
    }
}
