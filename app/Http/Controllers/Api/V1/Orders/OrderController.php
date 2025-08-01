<?php

namespace App\Http\Controllers\Api\V1\Orders;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Orders\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Services\OrderService;
use App\Enums\OrderStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends BaseApiController
{
    public function __construct(
        private OrderService $orderService
    ) {}

    /**
     * Liste des commandes de l'utilisateur
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'date_from', 'date_to', 'per_page']);
        $orders = $this->orderService->getUserOrders($request->user()->id, $filters);
        
        return $this->paginatedResponse(
            OrderResource::collection($orders),
            'Commandes récupérées avec succès'
        );
    }

    /**
     * Créer une commande depuis le panier
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $data = $request->validated();
        
        $order = $this->orderService->createOrderFromCart(
            $request->user(),
            $data['shipping'],
            $data['payment']
        );
        
        return $this->successResponse(
            new OrderResource($order),
            'Commande créée avec succès',
            201
        );
    }

    /**
     * Afficher une commande
     */
    public function show(string $id): JsonResponse
    {
        $order = $this->orderService->getOrder($id);
        
        // Vérifier que l'utilisateur peut voir cette commande
        if ($order->user_id !== auth()->id()) {
            return $this->forbiddenResponse('Accès non autorisé à cette commande');
        }
        
        return $this->successResponse(
            new OrderResource($order),
            'Commande récupérée avec succès'
        );
    }

    /**
     * Annuler une commande
     */
    public function cancel(string $id): JsonResponse
    {
        $order = $this->orderService->getOrder($id);
        
        // Vérifier que l'utilisateur peut annuler cette commande
        if ($order->user_id !== auth()->id()) {
            return $this->forbiddenResponse('Accès non autorisé à cette commande');
        }
        
        $order = $this->orderService->cancelOrder($id);
        
        return $this->successResponse(
            new OrderResource($order),
            'Commande annulée avec succès'
        );
    }

    /**
     * Statistiques des commandes (pour les vendeurs)
     */
    public function stats(Request $request): JsonResponse
    {
        $sellerId = $request->user()->role->value === 'VENDEUR' ? $request->user()->id : null;
        $stats = $this->orderService->getOrderStats($sellerId);
        
        return $this->successResponse($stats, 'Statistiques récupérées avec succès');
    }
}