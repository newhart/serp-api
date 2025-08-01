<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $clients = User::where('role', UserRole::CLIENT)->get();
        $products = Product::with('seller')->get();
        
        if ($clients->isEmpty() || $products->isEmpty()) {
            echo "❌ Clients ou produits manquants. Exécutez d'abord UserSeeder et ProductSeeder.\n";
            return;
        }

        for ($i = 1; $i <= 25; $i++) {
            $client = $clients->random();
            $orderProducts = $products->random(rand(1, 4));
            
            $subtotal = 0;
            $orderItems = [];
            
            foreach ($orderProducts as $product) {
                $quantity = rand(1, 3);
                $unitPrice = $product->price;
                $totalPrice = $unitPrice * $quantity;
                $subtotal += $totalPrice;
                
                $orderItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice
                ];
            }
            
            $shippingCost = $subtotal > 100 ? 0 : 9.90;
            $taxAmount = $subtotal * 0.20;
            $totalAmount = $subtotal + $shippingCost + $taxAmount;
            
            $order = Order::create([
                'id' => Str::uuid(),
                'user_id' => $client->id,
                'order_number' => 'CMD-' . date('Y') . '-' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'status' => collect([
                    OrderStatus::PENDING,
                    OrderStatus::CONFIRMED,
                    OrderStatus::PREPARING,
                    OrderStatus::SHIPPED,
                    OrderStatus::DELIVERED
                ])->random(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount,
                'currency' => 'EUR',
                'tracking_number' => 'TRK-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -8)),
                'estimated_delivery' => now()->addDays(rand(2, 7)),
                'delivered_at' => rand(0, 1) ? now()->subDays(rand(1, 15)) : null,
                
                // Adresse de livraison
                'shipping_first_name' => explode(' ', $client->name)[0],
                'shipping_last_name' => explode(' ', $client->name)[1] ?? '',
                'shipping_address' => $client->address,
                'shipping_city' => $client->city,
                'shipping_postal_code' => $client->postal_code,
                'shipping_country' => $client->country,
                'shipping_phone' => $client->phone,
                
                // Paiement
                'payment_type' => collect(['card', 'paypal', 'bank_transfer'])->random(),
                'payment_status' => collect(['pending', 'paid', 'failed'])->random(),
                'payment_reference' => 'PAY-' . strtoupper(substr(uniqid(), -10)),
                
                'created_at' => now()->subDays(rand(1, 30))
            ]);
            
            // Créer les items de commande
            foreach ($orderItems as $itemData) {
                OrderItem::create([
                    'id' => Str::uuid(),
                    'order_id' => $order->id,
                    'product_id' => $itemData['product']->id,
                    'seller_id' => $itemData['product']->seller_id,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_price' => $itemData['total_price'],
                    'product_name' => $itemData['product']->name,
                    'product_brand' => $itemData['product']->brand,
                    'product_sku' => $itemData['product']->sku,
                    'selected_options' => []
                ]);
            }
        }

        echo "✅ 25 commandes créées avec succès !\n";
    }
}