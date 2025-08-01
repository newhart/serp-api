<?php

namespace App\Repositories;

use App\Models\Product;
use App\Enums\ProductCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getFilteredProducts(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['seller'])
            ->active();

        // Filtres de recherche
        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('brand', 'like', '%' . $search . '%');
            });
        }

        if (isset($filters['category'])) {
            $query->byCategory(ProductCategory::from($filters['category']));
        }

        if (isset($filters['brand'])) {
            $query->byBrand($filters['brand']);
        }

        if (isset($filters['price_min']) || isset($filters['price_max'])) {
            $query->priceRange($filters['price_min'] ?? null, $filters['price_max'] ?? null);
        }

        if (isset($filters['condition'])) {
            $query->where('condition_type', $filters['condition']);
        }

        if (isset($filters['in_stock']) && $filters['in_stock']) {
            $query->inStock();
        }

        if (isset($filters['promo']) && $filters['promo']) {
            $query->promo();
        }

        // Tri
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        
        switch ($sortBy) {
            case 'price':
                $query->orderBy('price', $sortOrder);
                break;
            case 'rating':
                $query->orderBy('rating', $sortOrder);
                break;
            case 'popularity':
                $query->orderBy('reviews_count', $sortOrder);
                break;
            default:
                $query->orderBy('created_at', $sortOrder);
        }

        return $query->paginate($filters['per_page'] ?? 20);
    }

    public function getProductsBySeller(int $sellerId): Collection
    {
        return $this->model->where('seller_id', $sellerId)
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getRelatedProducts(Product $product, int $limit = 4): Collection
    {
        return $this->model->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->limit($limit)
            ->get();
    }

    public function getFeaturedProducts(int $limit = 8): Collection
    {
        return $this->model->active()
            ->inStock()
            ->where('rating', '>=', 4.0)
            ->orderBy('reviews_count', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getPromoProducts(int $limit = 12): Collection
    {
        return $this->model->active()
            ->promo()
            ->inStock()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getLowStockProducts(int $sellerId = null): Collection
    {
        $query = $this->model->active()
            ->whereRaw('in_stock <= min_stock');

        if ($sellerId) {
            $query->where('seller_id', $sellerId);
        }

        return $query->orderBy('in_stock', 'asc')->get();
    }

    public function updateStock(string $productId, int $quantity): bool
    {
        return $this->model->where('id', $productId)
            ->update(['in_stock' => $quantity]);
    }

    public function decreaseStock(string $productId, int $quantity): bool
    {
        $product = $this->findOrFail($productId);
        return $product->decreaseStock($quantity);
    }

    public function increaseStock(string $productId, int $quantity): void
    {
        $product = $this->findOrFail($productId);
        $product->increaseStock($quantity);
    }
}