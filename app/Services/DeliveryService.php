<?php

namespace App\Services;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\User;
use App\Repositories\DeliveryRepository;
use App\Enums\DeliveryStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class DeliveryService extends BaseService
{
    public function __construct(
        private DeliveryRepository $deliveryRepository
    ) {}

    public function createDelivery(Order $order): Delivery
    {
        try {
            $delivery = $this->deliveryRepository->create([
                'order_id' => $order->id,
                'status' => DeliveryStatus::ASSIGNED,
                'tracking_number' => $this->deliveryRepository->generateTrackingNumber(),
                'pickup_address' => $order->full_shipping_address,
                'estimated_delivery' => now()->addDays(3),
            ]);
            
            $this->logSuccess('create', 'Delivery', $delivery->id);
            
            return $delivery;
        } catch (\Exception $e) {
            $this->handleException($e, 'create', 'Delivery');
        }
    }

    public function assignToTransporter(string $deliveryId, User $transporter): Delivery
    {
        try {
            if ($transporter->role->value !== 'TRANSPORTEUR') {
                throw new \Exception('Seuls les transporteurs peuvent être assignés aux livraisons');
            }
            
            $this->deliveryRepository->assignDeliveryToTransporter($deliveryId, $transporter->id);
            
            $this->logSuccess('assign to transporter', 'Delivery', $deliveryId);
            
            return $this->deliveryRepository->findOrFail($deliveryId);
        } catch (\Exception $e) {
            $this->handleException($e, 'assign to transporter', 'Delivery');
        }
    }

    public function updateDeliveryStatus(string $deliveryId, DeliveryStatus $status, array $data = []): Delivery
    {
        try {
            $delivery = $this->deliveryRepository->findOrFail($deliveryId);
            
            // Mettre à jour le statut
            $this->deliveryRepository->updateDeliveryStatus($deliveryId, $status);
            
            // Mettre à jour les données additionnelles si fournies
            if (!empty($data)) {
                $this->deliveryRepository->update($delivery, $data);
            }
            
            // Mettre à jour le statut de la commande si livraison terminée
            if ($status === DeliveryStatus::DELIVERED) {
                $order = $delivery->order;
                $order->updateStatus(\App\Enums\OrderStatus::DELIVERED);
            }
            
            $this->logSuccess('update status', 'Delivery', $deliveryId);
            
            return $delivery->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update status', 'Delivery');
        }
    }

    public function getDeliveriesByTransporter(User $transporter, array $filters = []): LengthAwarePaginator
    {
        try {
            if ($transporter->role->value !== 'TRANSPORTEUR') {
                throw new \Exception('Seuls les transporteurs peuvent consulter leurs livraisons');
            }
            
            return $this->deliveryRepository->getDeliveriesByTransporter($transporter->id, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get deliveries by transporter', 'Delivery');
        }
    }

    public function getPendingDeliveries(): Collection
    {
        try {
            return $this->deliveryRepository->getPendingDeliveries();
        } catch (\Exception $e) {
            $this->handleException($e, 'get pending deliveries', 'Delivery');
        }
    }

    public function getInProgressDeliveries(User $transporter = null): Collection
    {
        try {
            $transporterId = null;
            if ($transporter && $transporter->role->value === 'TRANSPORTEUR') {
                $transporterId = $transporter->id;
            }
            
            return $this->deliveryRepository->getInProgressDeliveries($transporterId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get in progress deliveries', 'Delivery');
        }
    }

    public function trackDelivery(string $trackingNumber): ?Delivery
    {
        try {
            return $this->deliveryRepository->getDeliveryByTrackingNumber($trackingNumber);
        } catch (\Exception $e) {
            $this->handleException($e, 'track delivery', 'Delivery');
        }
    }

    public function getDelivery(string $id): Delivery
    {
        try {
            return $this->deliveryRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'get', 'Delivery');
        }
    }

    public function getDeliveryStats(User $transporter = null): array
    {
        try {
            $transporterId = null;
            if ($transporter && $transporter->role->value === 'TRANSPORTEUR') {
                $transporterId = $transporter->id;
            }
            
            return $this->deliveryRepository->getDeliveryStats($transporterId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get delivery stats', 'Delivery');
        }
    }

    public function confirmPickup(string $deliveryId): Delivery
    {
        try {
            return $this->updateDeliveryStatus($deliveryId, DeliveryStatus::PICKED_UP, [
                'pickup_date' => now(),
            ]);
        } catch (\Exception $e) {
            $this->handleException($e, 'confirm pickup', 'Delivery');
        }
    }

    public function markInTransit(string $deliveryId): Delivery
    {
        try {
            return $this->updateDeliveryStatus($deliveryId, DeliveryStatus::IN_TRANSIT);
        } catch (\Exception $e) {
            $this->handleException($e, 'mark in transit', 'Delivery');
        }
    }

    public function confirmDelivery(string $deliveryId, array $data = []): Delivery
    {
        try {
            $deliveryData = array_merge($data, [
                'actual_delivery' => now(),
            ]);
            
            return $this->updateDeliveryStatus($deliveryId, DeliveryStatus::DELIVERED, $deliveryData);
        } catch (\Exception $e) {
            $this->handleException($e, 'confirm delivery', 'Delivery');
        }
    }

    public function markDeliveryFailed(string $deliveryId, string $reason): Delivery
    {
        try {
            return $this->updateDeliveryStatus($deliveryId, DeliveryStatus::FAILED, [
                'delivery_notes' => $reason,
            ]);
        } catch (\Exception $e) {
            $this->handleException($e, 'mark delivery failed', 'Delivery');
        }
    }
}