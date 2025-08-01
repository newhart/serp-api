<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class PromotionResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'name' => $this->name,
            'description' => $this->description,
            'type' => [
                'value' => $this->type->value,
                'label' => $this->type->label(),
            ],
            'value' => $this->value,
            'discount_amount' => $this->discount_amount,
            'min_amount' => $this->min_amount,
            'max_discount' => $this->max_discount,
            'code' => $this->code,
            'usage_limit' => $this->usage_limit,
            'used_count' => $this->used_count,
            'applies_to' => $this->applies_to,
            'target_products' => $this->target_products,
            'target_categories' => $this->target_categories,
            'start_date' => $this->start_date->toISOString(),
            'end_date' => $this->end_date->toISOString(),
            'is_active' => $this->is_active,
            'is_valid' => $this->is_valid,
            
            // Statistiques
            'remaining_uses' => $this->usage_limit ? ($this->usage_limit - $this->used_count) : null,
            'usage_percentage' => $this->usage_limit ? round(($this->used_count / $this->usage_limit) * 100, 2) : null,
            
            // Relations
            'seller' => $this->whenLoaded('seller', function () {
                return [
                    'id' => $this->seller->id,
                    'name' => $this->seller->name,
                    'company_name' => $this->seller->company_name,
                ];
            }),
        ]);
    }
}