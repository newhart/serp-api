<?php

namespace App\Http\Requests\Orders;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\PaymentType;

class CreateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'shipping' => 'required|array',
            'shipping.first_name' => 'required|string|max:100',
            'shipping.last_name' => 'required|string|max:100',
            'shipping.company' => 'nullable|string|max:255',
            'shipping.address' => 'required|string',
            'shipping.city' => 'required|string|max:100',
            'shipping.postal_code' => 'required|string|max:10',
            'shipping.country' => 'required|string|max:100',
            'shipping.phone' => 'nullable|string|max:20',
            
            'payment' => 'required|array',
            'payment.type' => 'required|in:' . implode(',', array_column(PaymentType::cases(), 'value')),
            'payment.reference' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'shipping.required' => 'L\'adresse de livraison est obligatoire',
            'shipping.first_name.required' => 'Le prénom est obligatoire',
            'shipping.last_name.required' => 'Le nom est obligatoire',
            'shipping.address.required' => 'L\'adresse est obligatoire',
            'shipping.city.required' => 'La ville est obligatoire',
            'shipping.postal_code.required' => 'Le code postal est obligatoire',
            'shipping.country.required' => 'Le pays est obligatoire',
            
            'payment.required' => 'Les informations de paiement sont obligatoires',
            'payment.type.required' => 'Le type de paiement est obligatoire',
            'payment.type.in' => 'Type de paiement non valide',
        ];
    }
}