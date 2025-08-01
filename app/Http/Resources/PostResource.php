<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class PostResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'content' => $this->content,
            'excerpt' => $this->excerpt,
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
            ],
            'category' => [
                'value' => $this->category->value,
                'label' => $this->category->label(),
            ],
            'images' => $this->images,
            'main_image' => $this->main_image,
            'tags' => $this->tags,
            'likes_count' => $this->likes_count,
            'comments_count' => $this->comments_count,
            'shares_count' => $this->shares_count,
            'location' => $this->location,
            'is_active' => $this->is_active,
            
            // Informations produit pour les deals/showcases
            'product_info' => $this->when($this->type->value === 'deal' || $this->type->value === 'showcase', [
                'name' => $this->product_name,
                'brand' => $this->product_brand,
                'model' => $this->product_model,
                'year' => $this->product_year,
                'price' => $this->product_price,
                'condition' => $this->product_condition?->label(),
            ]),
            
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
            
            'comments' => $this->whenLoaded('comments', function () {
                return CommentResource::collection($this->comments);
            }),
            
            // Interaction utilisateur
            'is_liked_by_user' => $this->when(auth()->check(), function () {
                return $this->isLikedBy(auth()->user());
            }),
        ]);
    }
}