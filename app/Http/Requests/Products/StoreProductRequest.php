<?php

namespace App\Http\Requests\Products;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\ProductCategory;
use App\Enums\ProductCondition;

class StoreProductRequest extends FormRequest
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
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'category' => 'required|in:' . implode(',', array_column(ProductCategory::cases(), 'value')),
            'brand' => 'required|string|max:100',
            'condition_type' => 'required|in:' . implode(',', array_column(ProductCondition::cases(), 'value')),
            'in_stock' => 'required|integer|min:0',
            'min_stock' => 'nullable|integer|min:0',
            'vehicle_compatibility' => 'nullable|array',
            'vehicle_compatibility.*' => 'string',
            'features' => 'nullable|array',
            'features.*' => 'string',
            'specifications' => 'nullable|array',
            'images' => 'nullable|array|max:5',
            'images.*' => 'url',
            'sku' => 'nullable|string|max:50|unique:products,sku',
            'weight' => 'nullable|numeric|min:0',
            'dimensions' => 'nullable|array',
            'dimensions.length' => 'nullable|numeric|min:0',
            'dimensions.width' => 'nullable|numeric|min:0',
            'dimensions.height' => 'nullable|numeric|min:0',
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
            'name.required' => 'Le nom du produit est obligatoire',
            'description.required' => 'La description est obligatoire',
            'price.required' => 'Le prix est obligatoire',
            'price.min' => 'Le prix doit être positif',
            'category.required' => 'La catégorie est obligatoire',
            'brand.required' => 'La marque est obligatoire',
            'condition_type.required' => 'L\'état du produit est obligatoire',
            'in_stock.required' => 'La quantité en stock est obligatoire',
            'in_stock.min' => 'La quantité en stock doit être positive',
            'sku.unique' => 'Ce SKU est déjà utilisé',
            'images.max' => 'Maximum 5 images autorisées',
            'promo_percent.max' => 'Le pourcentage de promotion ne peut pas dépasser 100%',
        ];
    }
}