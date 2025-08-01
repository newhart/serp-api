<?php

namespace App\Repositories;

use App\Models\Promotion;
use App\Enums\PromotionType;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PromotionRepository extends BaseRepository
{
    public function __construct(Promotion $model)
    {
        parent::__construct($model);
    }

    public function getActivePromotions(): Collection
    {
        return $this->model->active()
            ->with(['seller'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getPromotionsBySeller(int $sellerId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->bySeller($sellerId)
            ->orderBy('created_at', 'desc');

        if (isset($filters['is_active'])) {
            if ($filters['is_active']) {
                $query->active();
            } else {
                $query->where('is_active', false);
            }
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function findByCode(string $code): ?Promotion
    {
        return $this->model->byCode($code)->active()->first();
    }

    public function getApplicablePromotions(int $sellerId, string $productId = null, string $category = null): Collection
    {
        $query = $this->model->active()->bySeller($sellerId);

        // Promotions pour tous les produits
        $query->orWhere(function($q) use ($sellerId) {
            $q->where('seller_id', $sellerId)
              ->where('applies_to', 'all_products')
              ->active();
        });

        // Promotions pour produit spécifique
        if ($productId) {
            $query->orWhere(function($q) use ($sellerId, $productId) {
                $q->where('seller_id', $sellerId)
                  ->where('applies_to', 'specific_products')
                  ->whereJsonContains('target_products', $productId)
                  ->active();
            });
        }

        // Promotions pour catégorie
        if ($category) {
            $query->orWhere(function($q) use ($sellerId, $category) {
                $q->where('seller_id', $sellerId)
                  ->where('applies_to', 'category')
                  ->whereJsonContains('target_categories', $category)
                  ->active();
            });
        }

        return $query->get();
    }

    public function validatePromoCode(string $code, int $sellerId): ?Promotion
    {
        $promotion = $this->findByCode($code);
        
        if (!$promotion || $promotion->seller_id !== $sellerId) {
            return null;
        }

        if (!$promotion->canBeUsed()) {
            return null;
        }

        return $promotion;
    }

    public function usePromotion(string $promotionId): bool
    {
        $promotion = $this->findOrFail($promotionId);
        
        if (!$promotion->canBeUsed()) {
            return false;
        }

        $promotion->incrementUsage();
        return true;
    }

    public function getExpiringPromotions(int $days = 7): Collection
    {
        return $this->model->active()
            ->where('end_date', '<=', now()->addDays($days))
            ->where('end_date', '>=', now())
            ->with(['seller'])
            ->orderBy('end_date', 'asc')
            ->get();
    }

    public function getPromotionStats(int $sellerId): array
    {
        $promotions = $this->model->bySeller($sellerId);

        return [
            'total_promotions' => $promotions->count(),
            'active_promotions' => $promotions->clone()->active()->count(),
            'total_usage' => $promotions->sum('used_count'),
            'most_used' => $promotions->clone()->orderBy('used_count', 'desc')->first(),
        ];
    }
}