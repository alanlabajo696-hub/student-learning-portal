<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,

            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],

            'comments_count' => (int) ($this->comments_count ?? 0),

            'comments' => CommentResource::collection(
                $this->whenLoaded('comments')
            ),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
