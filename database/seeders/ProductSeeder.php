<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;
use App\Enums\ProductCategory;
use App\Enums\ProductCondition;
use App\Enums\UserRole;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vendeurs = User::where('role', UserRole::VENDEUR)->get();
        
        if ($vendeurs->isEmpty()) {
            echo "❌ Aucun vendeur trouvé. Exécutez d'abord UserSeeder.\n";
            return;
        }

        $products = [
            // FREINAGE
            [
                'name' => 'Plaquettes de frein avant Bosch QuietCast',
                'description' => 'Plaquettes de frein avant de qualité premium pour véhicules européens. Technologie QuietCast pour un freinage silencieux et progressif. Compatible avec la plupart des véhicules Peugeot, Citroën et Renault.',
                'price' => 89.90,
                'original_price' => 109.90,
                'category' => 'freinage',
                'brand' => 'Bosch',
                'condition_type' => 'neuf',
                'in_stock' => 25,
                'min_stock' => 5,
                'vehicle_compatibility' => ['Peugeot 308', 'Citroën C4', 'Renault Mégane'],
                'features' => ['Faible niveau sonore', 'Excellente durabilité', 'Installation facile'],
                'specifications' => [
                    'Dimensions' => '150x60x18mm',
                    'Matériau' => 'Composite céramique',
                    'Température' => '-40°C à +400°C'
                ],
                'images' => [
                    'https://example.com/plaquettes-bosch-1.jpg',
                    'https://example.com/plaquettes-bosch-2.jpg'
                ],
                'weight' => 1.2,
                'dimensions' => ['length' => 15, 'width' => 8, 'height' => 3],
                'is_promo' => true,
                'promo_percent' => 18
            ],
            [
                'name' => 'Disques de frein avant Brembo Sport',
                'description' => 'Disques de frein haute performance Brembo pour conduite sportive. Surface ventilée pour dissipation optimale de la chaleur. Traitement anti-corrosion pour longévité maximale.',
                'price' => 245.50,
                'category' => 'freinage',
                'brand' => 'Brembo',
                'condition_type' => 'neuf',
                'in_stock' => 12,
                'min_stock' => 3,
                'vehicle_compatibility' => ['BMW Serie 3', 'Audi A4', 'Mercedes Classe C'],
                'features' => ['Ventilation optimisée', 'Performance sport', 'Anti-corrosion'],
                'specifications' => [
                    'Diamètre' => '320mm',
                    'Épaisseur' => '25mm',
                    'Poids' => '5.8kg'
                ],
                'images' => ['https://example.com/disques-brembo.jpg'],
                'weight' => 11.6
            ],

            // MOTEUR
            [
                'name' => 'Filtre à huile Mann W712/95',
                'description' => 'Filtre à huile de qualité OEM pour moteurs essence et diesel. Média filtrant haute efficacité pour protection optimale du moteur. Compatible avec de nombreux véhicules européens.',
                'price' => 12.90,
                'category' => 'moteur',
                'brand' => 'Mann-Filter',
                'condition_type' => 'neuf',
                'in_stock' => 150,
                'min_stock' => 20,
                'vehicle_compatibility' => ['Volkswagen Golf', 'Audi A3', 'Seat Leon', 'Skoda Octavia'],
                'features' => ['Filtration haute efficacité', 'Joint étanche inclus', 'Facile à installer'],
                'specifications' => [
                    'Filetage' => 'M20x1.5',
                    'Hauteur' => '86mm',
                    'Diamètre' => '76mm'
                ],
                'images' => ['https://example.com/filtre-mann.jpg'],
                'weight' => 0.3
            ],
            [
                'name' => 'Courroie de distribution Kit complet Gates',
                'description' => 'Kit de distribution complet Gates incluant courroie, galets tendeurs et pompe à eau. Qualité OEM pour remplacement à intervalles recommandés. Installation professionnelle recommandée.',
                'price' => 189.00,
                'category' => 'moteur',
                'brand' => 'Gates',
                'condition_type' => 'neuf',
                'in_stock' => 8,
                'min_stock' => 2,
                'vehicle_compatibility' => ['Peugeot 206', 'Citroën C3', 'Ford Fiesta'],
                'features' => ['Kit complet', 'Qualité OEM', 'Pompe à eau incluse'],
                'specifications' => [
                    'Longueur courroie' => '1256mm',
                    'Largeur' => '25mm',
                    'Nombre de dents' => '120'
                ],
                'images' => ['https://example.com/kit-gates.jpg'],
                'weight' => 2.8
            ],

            // SUSPENSION
            [
                'name' => 'Amortisseur avant Bilstein B4',
                'description' => 'Amortisseur avant Bilstein B4 pour confort optimal. Technologie monotube à gaz pour performance constante. Remplacement direct OEM avec qualité supérieure.',
                'price' => 145.00,
                'category' => 'suspension',
                'brand' => 'Bilstein',
                'condition_type' => 'neuf',
                'in_stock' => 16,
                'min_stock' => 4,
                'vehicle_compatibility' => ['BMW Serie 1', 'Mini Cooper'],
                'features' => ['Monotube à gaz', 'Confort optimal', 'Durabilité accrue'],
                'specifications' => [
                    'Course' => '140mm',
                    'Diamètre piston' => '46mm',
                    'Longueur totale' => '520mm'
                ],
                'images' => ['https://example.com/bilstein-b4.jpg'],
                'weight' => 2.1
            ],

            // CARROSSERIE
            [
                'name' => 'Optique avant droit Valeo',
                'description' => 'Phare avant droit Valeo pour remplacement direct. Optique claire avec réflecteur optimisé. Homologation CE pour conformité routière.',
                'price' => 285.50,
                'category' => 'carrosserie',
                'brand' => 'Valeo',
                'condition_type' => 'neuf',
                'in_stock' => 6,
                'min_stock' => 2,
                'vehicle_compatibility' => ['Renault Clio 4'],
                'features' => ['Homologation CE', 'Optique claire', 'Montage direct'],
                'specifications' => [
                    'Type' => 'H7 + H1',
                    'Couleur' => 'Noir',
                    'Avec feu de jour' => 'LED'
                ],
                'images' => ['https://example.com/optique-valeo.jpg'],
                'weight' => 3.2
            ],

            // PNEUMATIQUES
            [
                'name' => 'Pneu Michelin Pilot Sport 4 225/45R17',
                'description' => 'Pneu sport Michelin Pilot Sport 4 pour performances exceptionnelles. Excellent grip sur sec et mouillé. Longévité remarquable grâce à la technologie Michelin.',
                'price' => 165.00,
                'category' => 'pneumatiques',
                'brand' => 'Michelin',
                'condition_type' => 'neuf',
                'in_stock' => 20,
                'min_stock' => 4,
                'vehicle_compatibility' => ['Audi A3', 'BMW Serie 1', 'Mercedes Classe A'],
                'features' => ['Grip exceptionnel', 'Longue durée de vie', 'Faible résistance'],
                'specifications' => [
                    'Dimension' => '225/45R17',
                    'Indice charge' => '94Y',
                    'Résistance roulement' => 'A',
                    'Adhérence mouillé' => 'A'
                ],
                'images' => ['https://example.com/michelin-ps4.jpg'],
                'weight' => 10.5
            ],

            // ÉLECTRICITÉ
            [
                'name' => 'Batterie Varta Blue Dynamic 60Ah',
                'description' => 'Batterie de démarrage Varta Blue Dynamic 60Ah pour véhicules essence et diesel. Technologie plomb-acide améliorée pour fiabilité maximale. Garantie 2 ans.',
                'price' => 89.00,
                'category' => 'electricite',
                'brand' => 'Varta',
                'condition_type' => 'neuf',
                'in_stock' => 15,
                'min_stock' => 3,
                'vehicle_compatibility' => ['Peugeot 308', 'Renault Mégane', 'Citroën C4'],
                'features' => ['Démarrage fiable', 'Technologie avancée', 'Garantie 2 ans'],
                'specifications' => [
                    'Capacité' => '60Ah',
                    'Intensité' => '540A',
                    'Dimensions' => '242x175x190mm',
                    'Poids' => '15.6kg'
                ],
                'images' => ['https://example.com/varta-blue.jpg'],
                'weight' => 15.6
            ],

            // PRODUITS MOTO
            [
                'name' => 'Chaîne moto DID 525VX Gold',
                'description' => 'Chaîne de transmission DID 525VX pour motos sportives. Maillons X-Ring pour lubrification longue durée. Résistance exceptionnelle et performances optimales.',
                'price' => 125.00,
                'category' => 'moteur',
                'brand' => 'DID',
                'condition_type' => 'neuf',
                'in_stock' => 10,
                'min_stock' => 2,
                'vehicle_compatibility' => ['Yamaha R6', 'Honda CBR600RR', 'Kawasaki ZX-6R'],
                'features' => ['X-Ring étanchéité', 'Haute résistance', 'Or véritable'],
                'specifications' => [
                    'Pas' => '525',
                    'Maillons' => '120',
                    'Résistance' => '8600lbs'
                ],
                'images' => ['https://example.com/chaine-did.jpg'],
                'weight' => 1.8
            ],
            [
                'name' => 'Pneu moto Bridgestone Battlax S22 180/55ZR17',
                'description' => 'Pneu sport Bridgestone Battlax S22 pour motos sportives. Composé hybride pour grip optimal sur circuit et route. Profil optimisé pour agilité maximale.',
                'price' => 195.00,
                'category' => 'pneumatiques',
                'brand' => 'Bridgestone',
                'condition_type' => 'neuf',
                'in_stock' => 8,
                'min_stock' => 2,
                'vehicle_compatibility' => ['Yamaha R1', 'Honda CBR1000RR', 'Kawasaki ZX-10R'],
                'features' => ['Composé hybride', 'Grip exceptionnel', 'Profil sport'],
                'specifications' => [
                    'Dimension' => '180/55ZR17',
                    'Indice' => '73W',
                    'Usage' => 'Sport/Route'
                ],
                'images' => ['https://example.com/bridgestone-s22.jpg'],
                'weight' => 4.2
            ]
        ];

        foreach ($products as $index => $productData) {
            $seller = $vendeurs->random();
            
            Product::create([
                'id' => Str::uuid(),
                'seller_id' => $seller->id,
                'name' => $productData['name'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'original_price' => $productData['original_price'] ?? null,
                'category' => $productData['category'],
                'brand' => $productData['brand'],
                'condition_type' => $productData['condition_type'],
                'in_stock' => $productData['in_stock'],
                'min_stock' => $productData['min_stock'],
                'rating' => rand(35, 50) / 10, // 3.5 à 5.0
                'reviews_count' => rand(5, 25),
                'vehicle_compatibility' => $productData['vehicle_compatibility'],
                'features' => $productData['features'],
                'specifications' => $productData['specifications'],
                'images' => $productData['images'],
                'sku' => strtoupper(substr($productData['brand'], 0, 3)) . '-' . 
                        strtoupper(substr($productData['category'], 0, 3)) . '-' . 
                        str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'weight' => $productData['weight'],
                'dimensions' => $productData['dimensions'] ?? null,
                'is_active' => true,
                'is_promo' => $productData['is_promo'] ?? false,
                'promo_percent' => $productData['promo_percent'] ?? null,
            ]);
        }

        echo "✅ " . count($products) . " produits créés avec succès !\n";
    }
}