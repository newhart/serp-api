<?php

namespace App\Services;

use App\Models\Promotion;
use App\Models\User;
use App\Repositories\PromotionRepository;
use App\Enums\PromotionType;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PromotionService extends BaseService
{
    public function __construct(
        private PromotionRepository $promotionRepository
    ) {}

    public function getActivePromotions(): Collection
    {
        try {
            return $this->promotionRepository->getActivePromotions();
        } catch (\Exception $e) {
            $this->handleException($e, 'get active promotions', 'Promotion');
        }
    }

    public function createPromotion(array $data, User $seller): Promotion
    {
        try {
            $data['seller_id'] = $seller->id;
            
            // Générer un code unique si pas fourni
            if (empty($data['code']) && $data['type'] !== PromotionType::BUY_X_GET_Y->value) {
                $data['code'] = $this->generateUniqueCode();
            }
            
            $promotion = $this->promotionRepository->create($data);
            
            $this->logSuccess('create', 'Promotion', $promotion->id);
            
            return $promotion;
        } catch (\Exception $e) {
            $this->handleException($e, 'create', 'Promotion');
        }
    }

    public function updatePromotion(string $id, array $data): Promotion
    {
        try {
            $promotion = $this->promotionRepository->findOrFail($id);
            
            $this->promotionRepository->update($promotion, $data);
            
            $this->logSuccess('update', 'Promotion', $id);
            
            return $promotion->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update', 'Promotion');
        }
    }

    public function deletePromotion(string $id): bool
    {
        try {
            $promotion = $this->promotionRepository->findOrFail($id);
            $result = $this->promotionRepository->delete($promotion);
            
            $this->logSuccess('delete', 'Promotion', $id);
            
            return $result;
        } catch (\Exception $e) {
            $this->handleException($e, 'delete', 'Promotion');
        }
    }

    public function getPromotion(string $id): Promotion
    {
        try {
            return $this->promotionRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'get', 'Promotion');
        }
    }

    public function getPromotionsBySeller(int $sellerId, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->promotionRepository->getPromotionsBySeller($sellerId, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get promotions by seller', 'Promotion');
        }
    }

    public function validatePromoCode(string $code, int $sellerId): ?Promotion
    {
        try {
            return $this->promotionRepository->validatePromoCode($code, $sellerId);
        } catch (\Exception $e) {
            $this->handleException($e, 'validate promo code', 'Promotion');
        }
    }

    public function applyPromotion(string $promotionId, float $amount, int $quantity = 1): array
    {
        try {
            $promotion = $this->promotionRepository->findOrFail($promotionId);
            
            if (!$promotion->canBeUsed()) {
                return [
                    'success' => false,
                    'message' => 'Cette promotion n\'est plus valide',
                ];
            }
            
            $discount = $promotion->calculateDiscount($amount, $quantity);
            
            if ($discount <= 0) {
                return [
                    'success' => false,
                    'message' => 'Cette promotion ne s\'applique pas à votre commande',
                ];
            }
            
            // Marquer la promotion comme utilisée
            $this->promotionRepository->usePromotion($promotionId);
            
            $this->logSuccess('apply promotion', 'Promotion', $promotionId);
            
            return [
                'success' => true,
                'discount' => $discount,
                'final_amount' => $amount - $discount,
                'promotion' => $promotion,
            ];
        } catch (\Exception $e) {
            $this->handleException($e, 'apply promotion', 'Promotion');
        }
    }

    public function getApplicablePromotions(int $sellerId, string $productId = null, string $category = null): Collection
    {
        try {
            return $this->promotionRepository->getApplicablePromotions($sellerId, $productId, $category);
        } catch (\Exception $e) {
            $this->handleException($e, 'get applicable promotions', 'Promotion');
        }
    }

    public function getExpiringPromotions(int $days = 7): Collection
    {
        try {
            return $this->promotionRepository->getExpiringPromotions($days);
        } catch (\Exception $e) {
            $this->handleException($e, 'get expiring promotions', 'Promotion');
        }
    }

    public function getPromotionStats(int $sellerId): array
    {
        try {
            return $this->promotionRepository->getPromotionStats($sellerId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get promotion stats', 'Promotion');
        }
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'PROMO' . strtoupper(substr(uniqid(), -6));
        } while ($this->promotionRepository->findByCode($code));
        
        return $code;
    }
}