<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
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
            'content' => $this->content,
            'status' => $this->status,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
            
            // Relationships
            'author' => new UserResource($this->whenLoaded('user')),
            'post' => new PostResource($this->whenLoaded('post')),
            'parent' => new CommentResource($this->whenLoaded('parent')),
            'replies' => CommentResource::collection($this->whenLoaded('replies')),
            'replies_count' => $this->when(
                $this->relationLoaded('replies'),
                fn () => $this->replies->where('status', 'approved')->count()
            ),
            
            // Conditional fields
            'can_reply' => $this->when(
                $request->user() && $this->status === 'approved',
                true
            ),
            'can_edit' => $this->when(
                $request->user(),
                fn () => $request->user()->can('update', $this->resource)
            ),
            'can_delete' => $this->when(
                $request->user(),
                fn () => $request->user()->can('delete', $this->resource)
            ),
        ];
    }
}
