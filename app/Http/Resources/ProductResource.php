<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ProductResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'original_price' => $this->original_price,
            'discounted_price' => $this->discounted_price,
            'category' => [
                'value' => $this->category->value,
                'label' => $this->category->label(),
            ],
            'brand' => $this->brand,
            'condition_type' => [
                'value' => $this->condition_type->value,
                'label' => $this->condition_type->label(),
            ],
            'in_stock' => $this->in_stock,
            'min_stock' => $this->min_stock,
            'is_low_stock' => $this->is_low_stock,
            'rating' => $this->rating,
            'reviews_count' => $this->reviews_count,
            'vehicle_compatibility' => $this->vehicle_compatibility,
            'features' => $this->features,
            'specifications' => $this->specifications,
            'images' => $this->images,
            'main_image' => $this->main_image,
            'sku' => $this->sku,
            'weight' => $this->weight,
            'dimensions' => $this->dimensions,
            'is_active' => $this->is_active,
            'is_promo' => $this->is_promo,
            'promo_percent' => $this->promo_percent,
            
            // Relations
            'seller' => $this->whenLoaded('seller', function () {
                return [
                    'id' => $this->seller->id,
                    'name' => $this->seller->name,
                    'company_name' => $this->seller->company_name,
                    'avatar' => $this->seller->avatar,
                ];
            }),
            
            'reviews' => $this->whenLoaded('reviews', function () {
                return ProductReviewResource::collection($this->reviews);
            }),
        ]);
    }
}