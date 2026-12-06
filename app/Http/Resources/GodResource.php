<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GodResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $isFriend = $this->user_id !== null
            && $request->user()->friends()->where('users.id', $this->user_id)->exists();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'badge' => $this->badge,
            'sphere' => $this->sphere,
            'description' => $this->description,
            'symbols' => $this->symbols,
            'parents' => $this->parents,
            'siblings' => $this->siblings,
            'spouse' => $this->spouse,
            'children' => $this->children,
            'temple' => $this->temple,
            'myth' => $this->myth,
            'image_url' => $this->image_path ? asset('storage/'.$this->image_path) : null,
            'recorded_at' => $this->recorded_at,
            'created_at' => $this->created_at?->toIso8601String(),
            'owner' => $this->whenLoaded('user', fn () => $this->user ? [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'username' => $this->user->username,
            ] : null),
            'is_friend' => $isFriend,
        ];
    }
}
