<?php

namespace App\Http\Controllers\Api\V1\Deliveries;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\DeliveryResource;
use App\Services\DeliveryService;
use App\Enums\DeliveryStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeliveryController extends BaseApiController
{
    public function __construct(
        private DeliveryService $deliveryService
    ) {}

    /**
     * Livraisons du transporteur
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'per_page']);
        $deliveries = $this->deliveryService->getDeliveriesByTransporter($request->user(), $filters);
        
        return $this->paginatedResponse(
            DeliveryResource::collection($deliveries),
            'Livraisons récupérées avec succès'
        );
    }

    /**
     * Afficher une livraison
     */
    public function show(string $id): JsonResponse
    {
        $delivery = $this->deliveryService->getDelivery($id);
        
        return $this->successResponse(
            new DeliveryResource($delivery->load(['order.user', 'transporter'])),
            'Livraison récupérée avec succès'
        );
    }

    /**
     * Livraisons en attente
     */
    public function pending(): JsonResponse
    {
        $deliveries = $this->deliveryService->getPendingDeliveries();
        
        return $this->successResponse(
            DeliveryResource::collection($deliveries),
            'Livraisons en attente récupérées avec succès'
        );
    }

    /**
     * Livraisons en cours
     */
    public function inProgress(Request $request): JsonResponse
    {
        $deliveries = $this->deliveryService->getInProgressDeliveries($request->user());
        
        return $this->successResponse(
            DeliveryResource::collection($deliveries),
            'Livraisons en cours récupérées avec succès'
        );
    }

    /**
     * Tracking d'une livraison
     */
    public function track(Request $request): JsonResponse
    {
        $trackingNumber = $request->input('tracking_number');
        
        if (!$trackingNumber) {
            return $this->errorResponse('Numéro de suivi requis');
        }
        
        $delivery = $this->deliveryService->trackDelivery($trackingNumber);
        
        if (!$delivery) {
            return $this->notFoundResponse('Livraison non trouvée');
        }
        
        return $this->successResponse(
            new DeliveryResource($delivery->load(['order', 'transporter'])),
            'Informations de livraison récupérées avec succès'
        );
    }

    /**
     * Assigner une livraison au transporteur
     */
    public function assign(Request $request, string $id): JsonResponse
    {
        $delivery = $this->deliveryService->assignToTransporter($id, $request->user());
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Livraison assignée avec succès'
        );
    }

    /**
     * Confirmer la récupération
     */
    public function confirmPickup(string $id): JsonResponse
    {
        $delivery = $this->deliveryService->confirmPickup($id);
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Récupération confirmée avec succès'
        );
    }

    /**
     * Marquer en transit
     */
    public function markInTransit(string $id): JsonResponse
    {
        $delivery = $this->deliveryService->markInTransit($id);
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Livraison marquée en transit'
        );
    }

    /**
     * Confirmer la livraison
     */
    public function confirmDelivery(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'delivery_notes' => 'nullable|string',
            'signature_image' => 'nullable|url'
        ]);
        
        $delivery = $this->deliveryService->confirmDelivery(
            $id,
            $request->only(['delivery_notes', 'signature_image'])
        );
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Livraison confirmée avec succès'
        );
    }

    /**
     * Marquer la livraison comme échouée
     */
    public function markFailed(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'reason' => 'required|string'
        ]);
        
        $delivery = $this->deliveryService->markDeliveryFailed($id, $request->input('reason'));
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Livraison marquée comme échouée'
        );
    }

    /**
     * Mettre à jour le statut d'une livraison
     */
    public function updateStatus(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'status' => 'required|string|in:assigned,picked_up,in_transit,delivered,failed',
            'delivery_notes' => 'nullable|string',
            'signature_image' => 'nullable|url'
        ]);
        
        $status = DeliveryStatus::from($request->input('status'));
        $data = $request->only(['delivery_notes', 'signature_image']);
        
        $delivery = $this->deliveryService->updateDeliveryStatus($id, $status, $data);
        
        return $this->successResponse(
            new DeliveryResource($delivery),
            'Statut de livraison mis à jour avec succès'
        );
    }

    /**
     * Statistiques des livraisons
     */
    public function stats(Request $request): JsonResponse
    {
        $stats = $this->deliveryService->getDeliveryStats($request->user());
        
        return $this->successResponse($stats, 'Statistiques récupérées avec succès');
    }
}