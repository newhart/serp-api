<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class OrderResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'order_number' => $this->order_number,
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'subtotal' => $this->subtotal,
            'shipping_cost' => $this->shipping_cost,
            'tax_amount' => $this->tax_amount,
            'total_amount' => $this->total_amount,
            'currency' => $this->currency,
            'tracking_number' => $this->tracking_number,
            'estimated_delivery' => $this->estimated_delivery?->toDateString(),
            'delivered_at' => $this->delivered_at?->toISOString(),
            'is_completed' => $this->is_completed,
            'is_cancellable' => $this->is_cancellable,
            
            // Adresse de livraison
            'shipping_address' => [
                'first_name' => $this->shipping_first_name,
                'last_name' => $this->shipping_last_name,
                'company' => $this->shipping_company,
                'address' => $this->shipping_address,
                'city' => $this->shipping_city,
                'postal_code' => $this->shipping_postal_code,
                'country' => $this->shipping_country,
                'phone' => $this->shipping_phone,
                'full_address' => $this->full_shipping_address,
            ],
            
            // Paiement
            'payment' => [
                'type' => [
                    'value' => $this->payment_type->value,
                    'label' => $this->payment_type->label(),
                ],
                'status' => [
                    'value' => $this->payment_status->value,
                    'label' => $this->payment_status->label(),
                ],
                'reference' => $this->payment_reference,
            ],
            
            // Relations
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
            
            'items' => $this->whenLoaded('items', function () {
                return OrderItemResource::collection($this->items);
            }),
        ]);
    }
}