<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Clients particuliers
        $clients = [
            [
                'name' => 'Pierre Martin',
                'email' => 'pierre.martin@email.com',
                'role' => UserRole::CLIENT,
                'phone' => '0612345678',
                'address' => '15 rue de la République',
                'city' => 'Lyon',
                'postal_code' => '69002',
                'country' => 'France',
                'vehicles' => ['Peugeot 308 - 2019', 'Yamaha MT-07 - 2021']
            ],
            [
                'name' => 'Sophie Dubois',
                'email' => 'sophie.dubois@email.com',
                'role' => UserRole::CLIENT,
                'phone' => '0687654321',
                'address' => '42 avenue des Champs-Élysées',
                'city' => 'Paris',
                'postal_code' => '75008',
                'country' => 'France',
                'vehicles' => ['Renault Clio - 2020', 'Honda CB650R - 2022']
            ],
            [
                'name' => 'Marc Leroy',
                'email' => 'marc.leroy@email.com',
                'role' => UserRole::CLIENT,
                'phone' => '0634567890',
                'address' => '8 place de la Comédie',
                'city' => 'Montpellier',
                'postal_code' => '34000',
                'country' => 'France',
                'vehicles' => ['BMW Serie 3 - 2018']
            ]
        ];

        // Vendeurs professionnels
        $vendeurs = [
            [
                'name' => 'Jean-Luc Garnier',
                'email' => 'contact@autopiecesplus.fr',
                'role' => UserRole::VENDEUR,
                'phone' => '0456789012',
                'address' => '127 Zone Industrielle Nord',
                'city' => 'Marseille',
                'postal_code' => '13015',
                'country' => 'France',
                'company_name' => 'Auto Pièces Plus',
                'siret' => '12345678901234',
                'tva_number' => 'FR12345678901',
                'speciality' => 'Pièces détachées automobiles'
            ],
            [
                'name' => 'Marie Roussel',
                'email' => 'info@motobike-parts.fr',
                'role' => UserRole::VENDEUR,
                'phone' => '0512345678',
                'address' => '45 rue de l\'Industrie',
                'city' => 'Toulouse',
                'postal_code' => '31000',
                'country' => 'France',
                'company_name' => 'MotoBike Parts',
                'siret' => '98765432109876',
                'tva_number' => 'FR98765432109',
                'speciality' => 'Accessoires et pièces motos'
            ],
            [
                'name' => 'Thomas Bernard',
                'email' => 'vente@proautoparts.fr',
                'role' => UserRole::VENDEUR,
                'phone' => '0423456789',
                'address' => '89 boulevard de la Liberté',
                'city' => 'Lille',
                'postal_code' => '59000',
                'country' => 'France',
                'company_name' => 'Pro Auto Parts',
                'siret' => '11122334455667',
                'tva_number' => 'FR11122334455',
                'speciality' => 'Pièces de performance automobile'
            ]
        ];

        // Transporteurs
        $transporteurs = [
            [
                'name' => 'Antoine Moreau',
                'email' => 'a.moreau@expressliv.fr',
                'role' => UserRole::TRANSPORTEUR,
                'phone' => '0645678901',
                'address' => '23 avenue du Transport',
                'city' => 'Nantes',
                'postal_code' => '44000',
                'country' => 'France',
                'company_name' => 'Express Livraison',
                'vehicle_type' => 'Fourgon Renault Master',
                'coverage' => 'Loire-Atlantique, Vendée, Maine-et-Loire',
                'license' => 'TR-2023-001'
            ],
            [
                'name' => 'Fabrice Petit',
                'email' => 'f.petit@rapidtrans.fr',
                'role' => UserRole::TRANSPORTEUR,
                'phone' => '0578901234',
                'address' => '67 zone logistique',
                'city' => 'Strasbourg',
                'postal_code' => '67000',
                'country' => 'France',
                'company_name' => 'Rapid Transport',
                'vehicle_type' => 'Camion 3.5T Iveco',
                'coverage' => 'Alsace, Lorraine, Franche-Comté',
                'license' => 'TR-2023-002'
            ]
        ];

        // Mécaniciens
        $mecaniciens = [
            [
                'name' => 'Philippe Durand',
                'email' => 'p.durand@mecaniquepro.fr',
                'role' => UserRole::MECANICIEN,
                'phone' => '0634567890',
                'address' => '12 rue des Artisans',
                'city' => 'Bordeaux',
                'postal_code' => '33000',
                'country' => 'France',
                'garage_name' => 'Mécanique Pro Bordeaux',
                'speciality' => 'Mécanique générale et diagnostic électronique',
                'experience' => '15 ans d\'expérience'
            ],
            [
                'name' => 'Vincent Lambert',
                'email' => 'v.lambert@motomeca.fr',
                'role' => UserRole::MECANICIEN,
                'phone' => '0598765432',
                'address' => '78 avenue de la Moto',
                'city' => 'Nice',
                'postal_code' => '06000',
                'country' => 'France',
                'garage_name' => 'Moto Méca Nice',
                'speciality' => 'Spécialiste motos sportives',
                'experience' => '12 ans d\'expérience'
            ]
        ];

        // Garages
        $garages = [
            [
                'name' => 'Laurent Michaud',
                'email' => 'contact@garagemichaud.fr',
                'role' => UserRole::GARAGE,
                'phone' => '0445678901',
                'address' => '156 route nationale',
                'city' => 'Clermont-Ferrand',
                'postal_code' => '63000',
                'country' => 'France',
                'company_name' => 'Garage Michaud & Fils',
                'siret' => '33344455566778',
                'garage_name' => 'Garage Michaud & Fils',
                'services' => ['Révision complète', 'Contrôle technique', 'Carrosserie', 'Pneumatiques'],
                'brands' => ['Peugeot', 'Citroën', 'Renault', 'Ford']
            ]
        ];

        // Grossistes
        $grossistes = [
            [
                'name' => 'Robert Lefevre',
                'email' => 'pro@autodistrib.fr',
                'role' => UserRole::GROSSISTE,
                'phone' => '0456789012',
                'address' => '234 zone industrielle Sud',
                'city' => 'Rennes',
                'postal_code' => '35000',
                'country' => 'France',
                'company_name' => 'Auto Distribution France',
                'siret' => '55566677788999',
                'tva_number' => 'FR55566677788',
                'min_order' => 1000.00
            ]
        ];

        // Particuliers (vendeurs occasionnels)
        $particuliers = [
            [
                'name' => 'Nicolas Roux',
                'email' => 'n.roux@email.com',
                'role' => UserRole::PARTICULIER,
                'phone' => '0623456789',
                'address' => '9 impasse des Tilleuls',
                'city' => 'Dijon',
                'postal_code' => '21000',
                'country' => 'France',
                'vehicles' => ['Volkswagen Golf - 2016', 'Kawasaki Z900 - 2020'],
                'interests' => ['Tuning', 'Mécanique', 'Course automobile']
            ]
        ];

        // Créer tous les utilisateurs
        $allUsers = array_merge($clients, $vendeurs, $transporteurs, $mecaniciens, $garages, $grossistes, $particuliers);

        foreach ($allUsers as $userData) {
            User::create([
                'id' => Str::uuid(),
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => Hash::make('password123'),
                'role' => $userData['role'],
                'phone' => $userData['phone'],
                'address' => $userData['address'],
                'city' => $userData['city'],
                'postal_code' => $userData['postal_code'],
                'country' => $userData['country'],
                'is_verified' => true,
                'is_active' => true,
                'company_name' => $userData['company_name'] ?? null,
                'siret' => $userData['siret'] ?? null,
                'tva_number' => $userData['tva_number'] ?? null,
                'email_verified_at' => now(),
            ]);
        }

        echo "✅ " . count($allUsers) . " utilisateurs créés avec succès !\n";
    }
}