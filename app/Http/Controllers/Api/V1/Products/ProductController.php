<?php

namespace App\Http\Controllers\Api\V1\Products;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Products\StoreProductRequest;
use App\Http\Requests\Products\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends BaseApiController
{
    public function __construct(
        private ProductService $productService
    ) {}

    /**
     * Liste des produits avec filtres
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search', 'category', 'brand', 'price_min', 'price_max',
            'condition', 'in_stock', 'promo', 'sort_by', 'sort_order', 'per_page'
        ]);

        $products = $this->productService->getProducts($filters);
        
        return $this->paginatedResponse(
            ProductResource::collection($products),
            'Produits récupérés avec succès'
        );
    }

    /**
     * Créer un nouveau produit
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['seller_id'] = $request->user()->id;
        
        $product = $this->productService->createProduct($data);
        
        return $this->successResponse(
            new ProductResource($product),
            'Produit créé avec succès',
            201
        );
    }

    /**
     * Afficher un produit
     */
    public function show(string $id): JsonResponse
    {
        $product = $this->productService->getProduct($id);
        
        return $this->successResponse(
            new ProductResource($product),
            'Produit récupéré avec succès'
        );
    }

    /**
     * Mettre à jour un produit
     */
    public function update(UpdateProductRequest $request, string $id): JsonResponse
    {
        $product = $this->productService->updateProduct($id, $request->validated());
        
        return $this->successResponse(
            new ProductResource($product),
            'Produit mis à jour avec succès'
        );
    }

    /**
     * Supprimer un produit
     */
    public function destroy(string $id): JsonResponse
    {
        $this->productService->deleteProduct($id);
        
        return $this->successResponse(null, 'Produit supprimé avec succès');
    }

    /**
     * Produits d'un vendeur
     */
    public function byUser(Request $request, int $userId): JsonResponse
    {
        $products = $this->productService->getProductsBySeller($userId);
        
        return $this->successResponse(
            ProductResource::collection($products),
            'Produits du vendeur récupérés avec succès'
        );
    }

    /**
     * Produits en vedette
     */
    public function featured(): JsonResponse
    {
        $products = $this->productService->getFeaturedProducts();
        
        return $this->successResponse(
            ProductResource::collection($products),
            'Produits en vedette récupérés avec succès'
        );
    }

    /**
     * Produits en promotion
     */
    public function promo(): JsonResponse
    {
        $products = $this->productService->getPromoProducts();
        
        return $this->successResponse(
            ProductResource::collection($products),
            'Produits en promotion récupérés avec succès'
        );
    }

    /**
     * Produits similaires
     */
    public function related(string $id): JsonResponse
    {
        $products = $this->productService->getRelatedProducts($id);
        
        return $this->successResponse(
            ProductResource::collection($products),
            'Produits similaires récupérés avec succès'
        );
    }

    /**
     * Vérifier le stock
     */
    public function checkStock(Request $request, string $id): JsonResponse
    {
        $quantity = $request->input('quantity', 1);
        $available = $this->productService->checkStock($id, $quantity);
        
        return $this->successResponse([
            'available' => $available,
            'quantity' => $quantity
        ], 'Vérification de stock effectuée');
    }
}