<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ProductCategory;
use App\Enums\ProductCondition;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role->value === 'VENDEUR';
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $productId = $this->route('id');
        
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'category' => 'sometimes|in:' . implode(',', array_column(ProductCategory::cases(), 'value')),
            'brand' => 'sometimes|string|max:100',
            'condition_type' => 'sometimes|in:' . implode(',', array_column(ProductCondition::cases(), 'value')),
            'in_stock' => 'sometimes|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'vehicle_compatibility' => 'nullable|array',
            'vehicle_compatibility.*' => 'string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'specifications' => 'nullable|array',
            'images' => 'nullable|array|max:5',
            'images.*' => 'url',
            'sku' => 'nullable|string|max:50|unique:products,sku,' . $productId,
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|array',
            'dimensions.length' => 'nullable|numeric|min:0',
            'dimensions.width' => 'nullable|numeric|min:0',
            'dimensions.height' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'is_promo' => 'boolean',
            'promo_percent' => 'nullable|integer|min:0|max:100',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.string' => 'Le nom du produit doit être une chaîne de caractères',
            'price.min' => 'Le prix doit être positif',
            'in_stock.min' => 'La quantité en stock doit être positive',
            'sku.unique' => 'Ce SKU est déjà utilisé',
            'images.max' => 'Maximum 5 images autorisées',
            'promo_percent.max' => 'Le pourcentage de promotion ne peut pas dépasser 100%',
        ];
    }
}