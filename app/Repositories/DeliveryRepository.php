<?php

namespace App\Repositories;

use App\Models\Delivery;
use App\Enums\DeliveryStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeliveryRepository extends BaseRepository
{
    public function __construct(Delivery $model)
    {
        parent::__construct($model);
    }

    public function getDeliveriesByTransporter(int $transporterId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->byTransporter($transporterId)
            ->with(['order.user'])
            ->orderBy('created_at', 'desc');

        if (isset($filters['status'])) {
            $query->byStatus(DeliveryStatus::from($filters['status']));
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getPendingDeliveries(): Collection
    {
        return $this->model->pending()
            ->with(['order.user'])
            ->orderBy('created_at', 'asc')
            ->get();
    }

    public function getInProgressDeliveries(int $transporterId = null): Collection
    {
        $query = $this->model->inProgress()
            ->with(['order.user', 'transporter']);

        if ($transporterId) {
            $query->byTransporter($transporterId);
        }

        return $query->orderBy('estimated_delivery', 'asc')->get();
    }

    public function getDeliveryByTrackingNumber(string $trackingNumber): ?Delivery
    {
        return $this->model->where('tracking_number', $trackingNumber)
            ->with(['order.user', 'transporter'])
            ->first();
    }

    public function assignDeliveryToTransporter(string $deliveryId, int $transporterId): bool
    {
        $delivery = $this->findOrFail($deliveryId);
        return $delivery->assignToTransporter($transporterId);
    }

    public function updateDeliveryStatus(string $deliveryId, DeliveryStatus $status): bool
    {
        $delivery = $this->findOrFail($deliveryId);
        return $delivery->updateStatus($status);
    }

    public function generateTrackingNumber(): string
    {
        do {
            $trackingNumber = 'TRK-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -8));
        } while ($this->model->where('tracking_number', $trackingNumber)->exists());

        return $trackingNumber;
    }

    public function getDeliveryStats(int $transporterId = null): array
    {
        $query = $this->model->query();
        
        if ($transporterId) {
            $query->byTransporter($transporterId);
        }

        return [
            'total_deliveries' => $query->count(),
            'pending' => $query->clone()->byStatus(DeliveryStatus::ASSIGNED)->count(),
            'picked_up' => $query->clone()->byStatus(DeliveryStatus::PICKED_UP)->count(),
            'in_transit' => $query->clone()->byStatus(DeliveryStatus::IN_TRANSIT)->count(),
            'delivered' => $query->clone()->byStatus(DeliveryStatus::DELIVERED)->count(),
            'failed' => $query->clone()->byStatus(DeliveryStatus::FAILED)->count(),
            'avg_delivery_time' => $query->clone()
                ->whereNotNull('pickup_date')
                ->whereNotNull('actual_delivery')
                ->get()
                ->avg('delivery_time'),
        ];
    }

    public function getDeliveriesForOrder(string $orderId): Collection
    {
        return $this->model->where('order_id', $orderId)
            ->with(['transporter'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}