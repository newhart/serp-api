<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        echo "🚀 Démarrage du seeding de la base de données SERP...\n\n";
        
        $this->call([
            UserSeeder::class,
            ProductSeeder::class,
            PostSeeder::class,
            ArticleSeeder::class,
            OrderSeeder::class,
        ]);
        
        echo "\n🎉 Seeding terminé avec succès !\n";
        echo "📊 Votre plateforme SERP est maintenant prête avec des données réalistes !\n\n";
        
        echo "👥 Comptes de test créés :\n";
        echo "- Client : pierre.martin@email.com (password: password123)\n";
        echo "- Vendeur : contact@autopiecesplus.fr (password: password123)\n";
        echo "- Transporteur : a.moreau@expressliv.fr (password: password123)\n";
        echo "- Mécanicien : p.durand@mecaniquepro.fr (password: password123)\n\n";
    }
}