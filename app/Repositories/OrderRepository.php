<?php

namespace App\Repositories;

use App\Models\Order;
use App\Enums\OrderStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    public function getUserOrders(int $userId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['items.product'])
            ->byUser($userId);

        if (isset($filters['status'])) {
            $query->byStatus(OrderStatus::from($filters['status']));
        }

        if (isset($filters['date_from'])) {
            $query->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getSellerOrders(int $sellerId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['items' => function($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            }, 'user'])
            ->whereHas('items', function($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            });

        if (isset($filters['status'])) {
            $query->byStatus(OrderStatus::from($filters['status']));
        }

        return $query->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getRecentOrders(int $days = 30): Collection
    {
        return $this->model->recent($days)
            ->with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getOrdersByStatus(OrderStatus $status): Collection
    {
        return $this->model->byStatus($status)
            ->with(['user', 'items'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function generateUniqueOrderNumber(): string
    {
        do {
            $orderNumber = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
        } while ($this->model->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

    public function updateOrderStatus(string $orderId, OrderStatus $status): bool
    {
        $order = $this->findOrFail($orderId);
        return $order->updateStatus($status);
    }

    public function getOrderStats(int $sellerId = null): array
    {
        $query = $this->model->query();
        
        if ($sellerId) {
            $query->whereHas('items', function($q) use ($sellerId) {
                $q->where('seller_id', $sellerId);
            });
        }

        return [
            'total_orders' => $query->count(),
            'pending_orders' => $query->clone()->byStatus(OrderStatus::PENDING)->count(),
            'confirmed_orders' => $query->clone()->byStatus(OrderStatus::CONFIRMED)->count(),
            'preparing_orders' => $query->clone()->byStatus(OrderStatus::PREPARING)->count(),
            'shipped_orders' => $query->clone()->byStatus(OrderStatus::SHIPPED)->count(),
            'delivered_orders' => $query->clone()->byStatus(OrderStatus::DELIVERED)->count(),
            'cancelled_orders' => $query->clone()->byStatus(OrderStatus::CANCELLED)->count(),
            'total_revenue' => $query->clone()->completed()->sum('total_amount'),
            'monthly_revenue' => $query->clone()->completed()
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_amount'),
        ];
    }
}