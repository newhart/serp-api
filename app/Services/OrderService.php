<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use App\Repositories\OrderRepository;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderService extends BaseService
{
    public function __construct(
        private OrderRepository $orderRepository,
        private CartRepository $cartRepository,
        private ProductRepository $productRepository
    ) {}

    public function getUserOrders(int $userId, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->orderRepository->getUserOrders($userId, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get user orders', 'Order');
        }
    }

    public function getOrder(string $id): Order
    {
        try {
            return $this->orderRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'get order', 'Order');
        }
    }

    public function createOrderFromCart(User $user, array $shippingData, array $paymentData): Order
    {
        try {
            $cartItems = $this->cartRepository->getUserCart($user->id);
            
            if ($cartItems->isEmpty()) {
                throw new \Exception('Le panier est vide');
            }

            // Vérifier le stock
            foreach ($cartItems as $item) {
                if (!$this->productRepository->find($item->product_id)) {
                    throw new \Exception('Produit non trouvé: ' . $item->product->name);
                }
                
                if ($item->product->in_stock < $item->quantity) {
                    throw new \Exception('Stock insuffisant pour: ' . $item->product->name);
                }
            }

            // Créer la commande
            $order = $this->orderRepository->create([
                'user_id' => $user->id,
                'order_number' => $this->orderRepository->generateUniqueOrderNumber(),
                'status' => OrderStatus::PENDING,
                'subtotal' => 0,
                'shipping_cost' => $this->calculateShippingCost($cartItems),
                'tax_amount' => 0,
                'total_amount' => 0,
                'currency' => 'EUR',
                
                // Adresse de livraison
                'shipping_first_name' => $shippingData['first_name'],
                'shipping_last_name' => $shippingData['last_name'],
                'shipping_company' => $shippingData['company'] ?? null,
                'shipping_address' => $shippingData['address'],
                'shipping_city' => $shippingData['city'],
                'shipping_postal_code' => $shippingData['postal_code'],
                'shipping_country' => $shippingData['country'],
                'shipping_phone' => $shippingData['phone'] ?? null,
                
                // Paiement
                'payment_type' => $paymentData['type'],
                'payment_status' => PaymentStatus::PENDING,
                'payment_reference' => $paymentData['reference'] ?? null,
            ]);

            // Créer les items de commande
            foreach ($cartItems as $cartItem) {
                $order->items()->create([
                    'product_id' => $cartItem->product_id,
                    'seller_id' => $cartItem->product->seller_id,
                    'quantity' => $cartItem->quantity,
                    'unit_price' => $cartItem->product->discounted_price,
                    'total_price' => $cartItem->product->discounted_price * $cartItem->quantity,
                    'product_name' => $cartItem->product->name,
                    'product_brand' => $cartItem->product->brand,
                    'product_sku' => $cartItem->product->sku,
                    'selected_options' => $cartItem->selected_options,
                ]);

                // Diminuer le stock
                $this->productRepository->decreaseStock(
                    $cartItem->product_id,
                    $cartItem->quantity
                );
            }

            // Calculer les totaux
            $order->calculateTotals();

            // Vider le panier
            $this->cartRepository->clearCart($user->id);

            $this->logSuccess('create order from cart', 'Order', $order->id);

            return $order;
        } catch (\Exception $e) {
            $this->handleException($e, 'create order from cart', 'Order');
        }
    }

    public function updateOrderStatus(string $orderId, OrderStatus $status): Order
    {
        try {
            $order = $this->orderRepository->findOrFail($orderId);
            
            if (!$order->canTransitionTo($status)) {
                throw new \Exception('Transition de statut non autorisée');
            }

            $this->orderRepository->updateOrderStatus($orderId, $status);
            
            $this->logSuccess('update order status', 'Order', $orderId);
            
            return $order->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update order status', 'Order');
        }
    }

    public function cancelOrder(string $orderId): Order
    {
        try {
            $order = $this->orderRepository->findOrFail($orderId);
            
            if (!$order->is_cancellable) {
                throw new \Exception('Cette commande ne peut pas être annulée');
            }

            // Remettre le stock
            foreach ($order->items as $item) {
                $this->productRepository->increaseStock(
                    $item->product_id,
                    $item->quantity
                );
            }

            $this->orderRepository->updateOrderStatus($orderId, OrderStatus::CANCELLED);
            
            $this->logSuccess('cancel order', 'Order', $orderId);
            
            return $order->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'cancel order', 'Order');
        }
    }

    public function getSellerOrders(int $sellerId, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->orderRepository->getSellerOrders($sellerId, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get seller orders', 'Order');
        }
    }

    public function getOrderStats(int $sellerId = null): array
    {
        try {
            return $this->orderRepository->getOrderStats($sellerId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get order stats', 'Order');
        }
    }

    private function calculateShippingCost(Collection $cartItems): float
    {
        // Logique de calcul des frais de port
        $total = $cartItems->sum('total_price');
        
        if ($total >= 50) {
            return 0; // Livraison gratuite
        }
        
        return 5.99; // Frais de port standard
    }
}