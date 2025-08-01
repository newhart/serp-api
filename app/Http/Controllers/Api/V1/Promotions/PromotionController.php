<?php

namespace App\Http\Controllers\Api\V1\Promotions;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Promotions\StorePromotionRequest;
use App\Http\Requests\Promotions\UpdatePromotionRequest;
use App\Http\Resources\PromotionResource;
use App\Services\PromotionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PromotionController extends BaseApiController
{
    public function __construct(
        private PromotionService $promotionService
    ) {}

    /**
     * Liste des promotions du vendeur
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['is_active', 'per_page']);
        $promotions = $this->promotionService->getPromotionsBySeller($request->user()->id, $filters);
        
        return $this->paginatedResponse(
            PromotionResource::collection($promotions),
            'Promotions récupérées avec succès'
        );
    }

    /**
     * Créer une nouvelle promotion
     */
    public function store(StorePromotionRequest $request): JsonResponse
    {
        $promotion = $this->promotionService->createPromotion($request->validated(), $request->user());
        
        return $this->successResponse(
            new PromotionResource($promotion),
            'Promotion créée avec succès',
            201
        );
    }

    /**
     * Afficher une promotion
     */
    public function show(string $id): JsonResponse
    {
        $promotion = $this->promotionService->getPromotion($id);
        
        return $this->successResponse(
            new PromotionResource($promotion->load('seller')),
            'Promotion récupérée avec succès'
        );
    }

    /**
     * Mettre à jour une promotion
     */
    public function update(UpdatePromotionRequest $request, string $id): JsonResponse
    {
        $promotion = $this->promotionService->updatePromotion($id, $request->validated());
        
        return $this->successResponse(
            new PromotionResource($promotion),
            'Promotion mise à jour avec succès'
        );
    }

    /**
     * Supprimer une promotion
     */
    public function destroy(string $id): JsonResponse
    {
        $this->promotionService->deletePromotion($id);
        
        return $this->successResponse(null, 'Promotion supprimée avec succès');
    }

    /**
     * Promotions actives
     */
    public function active(): JsonResponse
    {
        $promotions = $this->promotionService->getActivePromotions();
        
        return $this->successResponse(
            PromotionResource::collection($promotions),
            'Promotions actives récupérées avec succès'
        );
    }

    /**
     * Valider un code promo
     */
    public function validateCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
            'seller_id' => 'required|integer|exists:users,id'
        ]);
        
        $promotion = $this->promotionService->validatePromoCode(
            $request->input('code'),
            $request->input('seller_id')
        );
        
        if (!$promotion) {
            return $this->errorResponse('Code promo invalide ou expiré', null, 404);
        }
        
        return $this->successResponse(
            new PromotionResource($promotion),
            'Code promo valide'
        );
    }

    /**
     * Appliquer une promotion
     */
    public function apply(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'quantity' => 'integer|min:1'
        ]);
        
        $result = $this->promotionService->applyPromotion(
            $id,
            $request->input('amount'),
            $request->input('quantity', 1)
        );
        
        if (!$result['success']) {
            return $this->errorResponse($result['message']);
        }
        
        return $this->successResponse([
            'discount' => $result['discount'],
            'final_amount' => $result['final_amount'],
            'promotion' => new PromotionResource($result['promotion'])
        ], 'Promotion appliquée avec succès');
    }

    /**
     * Promotions applicables
     */
    public function applicable(Request $request): JsonResponse
    {
        $promotions = $this->promotionService->getApplicablePromotions(
            $request->input('seller_id'),
            $request->input('product_id'),
            $request->input('category')
        );
        
        return $this->successResponse(
            PromotionResource::collection($promotions),
            'Promotions applicables récupérées avec succès'
        );
    }

    /**
     * Promotions expirant bientôt
     */
    public function expiring(Request $request): JsonResponse
    {
        $days = $request->input('days', 7);
        $promotions = $this->promotionService->getExpiringPromotions($days);
        
        return $this->successResponse(
            PromotionResource::collection($promotions),
            'Promotions expirant bientôt récupérées avec succès'
        );
    }

    /**
     * Statistiques des promotions
     */
    public function stats(Request $request): JsonResponse
    {
        $stats = $this->promotionService->getPromotionStats($request->user()->id);
        
        return $this->successResponse($stats, 'Statistiques récupérées avec succès');
    }
}