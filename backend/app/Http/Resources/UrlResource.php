<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class UrlResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'original_url' => $this->original_url,
            'short_code' => $this->short_code,
            'slug' => $this->slug,
            'custom_alias' => $this->custom_alias,
            'short_url' => url($this->custom_alias ?? $this->short_code),
            'clicks'=> $this->clicks,
            'expire_at' => $this->expire_at ? Carbon::parse($this->expire_at)->diffForHumans(): null,
            'created_at' => $this->created_at ? Carbon::parse($this->created_at)->format('m-d-Y'): null,
            'is_expired' => $this->expire_at && $this->expire_at->isPast(),
        ];
    }
}
