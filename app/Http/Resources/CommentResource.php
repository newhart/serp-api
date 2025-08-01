<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class CommentResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'content' => $this->content,
            'likes_count' => $this->likes_count,
            'is_active' => $this->is_active,
            'is_reply' => $this->is_reply,
            
            // Relations
            'author' => $this->whenLoaded('author', function () {
                return [
                    'id' => $this->author->id,
                    'name' => $this->author->name,
                    'avatar' => $this->author->avatar,
                    'role' => [
                        'value' => $this->author->role->value,
                        'label' => $this->author->role->label(),
                    ],
                ];
            }),
            
            'post' => $this->whenLoaded('post', function () {
                return [
                    'id' => $this->post->id,
                    'content' => substr($this->post->content, 0, 100) . '...',
                ];
            }),
            
            'parent' => $this->whenLoaded('parent', function () {
                return new CommentResource($this->parent);
            }),
            
            'replies' => $this->whenLoaded('replies', function () {
                return CommentResource::collection($this->replies);
            }),
            
            // Interaction utilisateur
            'is_liked_by_user' => $this->when(auth()->check(), function () {
                return $this->isLikedBy(auth()->user());
            }),
        ]);
    }
}