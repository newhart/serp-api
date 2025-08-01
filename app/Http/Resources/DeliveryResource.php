<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class DeliveryResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'status' => [
                'value' => $this->status->value,
                'label' => $this->status->label(),
            ],
            'tracking_number' => $this->tracking_number,
            'pickup_address' => $this->pickup_address,
            'pickup_date' => $this->pickup_date?->toISOString(),
            'estimated_delivery' => $this->estimated_delivery?->toISOString(),
            'actual_delivery' => $this->actual_delivery?->toISOString(),
            'delivery_notes' => $this->delivery_notes,
            'signature_image' => $this->signature_image,
            'is_completed' => $this->is_completed,
            'is_failed' => $this->is_failed,
            'delivery_time' => $this->delivery_time,
            
            // Relations
            'order' => $this->whenLoaded('order', function () {
                return [
                    'id' => $this->order->id,
                    'order_number' => $this->order->order_number,
                    'total_amount' => $this->order->total_amount,
                    'shipping_address' => $this->order->full_shipping_address,
                ];
            }),
            
            'transporter' => $this->whenLoaded('transporter', function () {
                return $this->transporter ? [
                    'id' => $this->transporter->id,
                    'name' => $this->transporter->name,
                    'company_name' => $this->transporter->company_name,
                    'phone' => $this->transporter->phone,
                ] : null;
            }),
        ]);
    }
}