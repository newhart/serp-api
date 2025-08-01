<?php

namespace App\Repositories;

use App\Models\CartItem;
use Illuminate\Database\Eloquent\Collection;

class CartRepository extends BaseRepository
{
    public function __construct(CartItem $model)
    {
        parent::__construct($model);
    }

    public function getUserCart(int $userId): Collection
    {
        return $this->model->with(['product.seller'])
            ->byUser($userId)
            ->get();
    }

    public function addToCart(int $userId, string $productId, int $quantity = 1, array $options = []): CartItem
    {
        $cartItem = $this->model->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->updateQuantity($cartItem->quantity + $quantity);
            return $cartItem;
        }

        return $this->create([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => $quantity,
            'selected_options' => $options,
        ]);
    }

    public function updateQuantity(int $userId, string $productId, int $quantity): bool
    {
        $cartItem = $this->model->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if (!$cartItem) {
            return false;
        }

        $cartItem->updateQuantity($quantity);
        return true;
    }

    public function removeFromCart(int $userId, string $productId): bool
    {
        return $this->model->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete() > 0;
    }

    public function clearCart(int $userId): bool
    {
        return $this->model->byUser($userId)->delete() > 0;
    }

    public function getCartTotal(int $userId): float
    {
        return $this->getUserCart($userId)->sum('total_price');
    }

    public function getCartItemsCount(int $userId): int
    {
        return $this->model->byUser($userId)->sum('quantity');
    }

    public function mergeCart(int $fromUserId, int $toUserId): void
    {
        $fromCartItems = $this->getUserCart($fromUserId);
        
        foreach ($fromCartItems as $item) {
            $this->addToCart(
                $toUserId,
                $item->product_id,
                $item->quantity,
                $item->selected_options ?? []
            );
        }
        
        $this->clearCart($fromUserId);
    }
}