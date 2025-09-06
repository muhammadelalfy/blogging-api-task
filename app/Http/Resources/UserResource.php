<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->when(
                $request->user() && ($request->user()->id === $this->id || $request->user()->isAdmin()),
                $this->email
            ),
            'email_verified_at' => $this->when(
                $request->user() && $request->user()->id === $this->id,
                $this->email_verified_at?->toISOString()
            ),
            'created_at' => $this->created_at->toISOString(),
            
            // Relationships
            'posts' => PostResource::collection($this->whenLoaded('posts')),
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
            
            // Counts
            'posts_count' => $this->whenCounted('posts'),
            'comments_count' => $this->whenCounted('comments'),
        ];
    }
}
