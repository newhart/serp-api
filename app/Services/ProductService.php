<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\ProductRepository;
use App\Enums\ProductCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductService extends BaseService
{
    public function __construct(
        private ProductRepository $productRepository
    ) {}

    public function getProducts(array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->productRepository->getFilteredProducts($filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get products', 'Product');
        }
    }

    public function getProduct(string $id): Product
    {
        try {
            return $this->productRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'get product', 'Product');
        }
    }

    public function createProduct(array $data): Product
    {
        try {
            // Générer un SKU si non fourni
            if (empty($data['sku'])) {
                $data['sku'] = $this->generateSKU($data);
            }

            $product = $this->productRepository->create($data);
            
            $this->logSuccess('create', 'Product', $product->id);
            
            return $product;
        } catch (\Exception $e) {
            $this->handleException($e, 'create', 'Product');
        }
    }

    public function updateProduct(string $id, array $data): Product
    {
        try {
            $product = $this->productRepository->findOrFail($id);
            
            $this->productRepository->update($product, $data);
            
            $this->logSuccess('update', 'Product', $id);
            
            return $product->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update', 'Product');
        }
    }

    public function deleteProduct(string $id): bool
    {
        try {
            $product = $this->productRepository->findOrFail($id);
            $result = $this->productRepository->delete($product);
            
            $this->logSuccess('delete', 'Product', $id);
            
            return $result;
        } catch (\Exception $e) {
            $this->handleException($e, 'delete', 'Product');
        }
    }

    public function getProductsBySeller(int $sellerId): Collection
    {
        try {
            return $this->productRepository->getProductsBySeller($sellerId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get products by seller', 'Product');
        }
    }

    public function getFeaturedProducts(int $limit = 8): Collection
    {
        try {
            return $this->productRepository->getFeaturedProducts($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get featured products', 'Product');
        }
    }

    public function getPromoProducts(int $limit = 12): Collection
    {
        try {
            return $this->productRepository->getPromoProducts($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get promo products', 'Product');
        }
    }

    public function getRelatedProducts(string $productId, int $limit = 4): Collection
    {
        try {
            $product = $this->productRepository->findOrFail($productId);
            return $this->productRepository->getRelatedProducts($product, $limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get related products', 'Product');
        }
    }

    public function updateStock(string $productId, int $quantity): bool
    {
        try {
            $result = $this->productRepository->updateStock($productId, $quantity);
            
            $this->logSuccess('update stock', 'Product', $productId);
            
            return $result;
        } catch (\Exception $e) {
            $this->handleException($e, 'update stock', 'Product');
        }
    }

    public function checkStock(string $productId, int $requiredQuantity): bool
    {
        try {
            $product = $this->productRepository->findOrFail($productId);
            return $product->in_stock >= $requiredQuantity;
        } catch (\Exception $e) {
            $this->handleException($e, 'check stock', 'Product');
        }
    }

    public function getLowStockProducts(int $sellerId = null): Collection
    {
        try {
            return $this->productRepository->getLowStockProducts($sellerId);
        } catch (\Exception $e) {
            $this->handleException($e, 'get low stock products', 'Product');
        }
    }

    private function generateSKU(array $data): string
    {
        $prefix = strtoupper(substr($data['brand'], 0, 3));
        $category = strtoupper(substr($data['category'], 0, 3));
        $timestamp = substr(time(), -6);
        
        return $prefix . '-' . $category . '-' . $timestamp;
    }
}