<?php

namespace App\Http\Resources\Me;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MeSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [

            'id' => $this->id,

            'device' =>

            trim(
                ($this->device['platform'] ?? '') .
                    ' · ' .
                    ($this->device['browser'] ?? '')
            ),

            'location' =>

            $this->location['city']
                ?? $this->location['ip']
                ?? null,

            'last_active' => optional(
                $this->last_activity_at
            )->diffForHumans(),

            'current' =>

            optional(
                $request->user()->currentAccessToken()
            )->id === $this->personal_access_token_id,

        ];
    }
}
