<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ArticleResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'title' => $this->title,
            'content' => $this->content,
            'summary' => $this->summary,
            'excerpt' => $this->excerpt,
            'cover_image' => $this->cover_image,
            'images' => $this->images,
            'category' => [
                'value' => $this->category->value,
                'label' => $this->category->label(),
            ],
            'tags' => $this->tags,
            'likes_count' => $this->likes_count,
            'views_count' => $this->views_count,
            'read_time' => $this->estimated_read_time,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'published_at' => $this->published_at?->toISOString(),
            
            // Relations
            'author' => $this->whenLoaded('author', function () {
                return [
                    'id' => $this->author->id,
                    'name' => $this->author->name,
                    'company_name' => $this->author->company_name,
                    'avatar' => $this->author->avatar,
                    'role' => [
                        'value' => $this->author->role->value,
                        'label' => $this->author->role->label(),
                    ],
                ];
            }),
        ]);
    }
}