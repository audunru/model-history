<?php

namespace audunru\ModelHistory\Resources;

use audunru\ModelHistory\Models\Change;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Change */
class History extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @SuppressWarnings("unused")
     */
    public function toArray(Request $request): array
    {
        $dateFormat = config('model-history.date_format', 'Y-m-d H:i:s');

        return [
            'id' => $this->id,
            /** @var array{original: array<string, mixed>, updated: array<string, mixed>} */
            'changes' => array_map(fn (array $attributes) => $attributes ?: (object) [], $this->changes),
            'owner' => [
                /** @var int|string|null */
                'id' => $this->owner?->id,
                /** @var string|null */
                'name' => $this->owner?->name,
                /** @var string|null */
                'email' => $this->owner?->email,
            ],
            'created_at' => $this->created_at->format($dateFormat),
            'updated_at' => $this->updated_at->format($dateFormat),
        ];
    }
}
