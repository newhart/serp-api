<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\User;
use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\UserRole;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::whereIn('role', [UserRole::MECANICIEN, UserRole::GARAGE, UserRole::VENDEUR])->get();
        
        if ($authors->isEmpty()) {
            echo "❌ Aucun auteur qualifié trouvé. Exécutez d'abord UserSeeder.\n";
            return;
        }

        $articles = [
            [
                'title' => 'Comment changer ses plaquettes de frein en 10 étapes',
                'summary' => 'Guide complet pour remplacer vos plaquettes de frein en toute sécurité.',
                'content' => "Guide détaillé pour le changement de plaquettes de frein.\n\nÉtapes principales :\n1. Préparation du véhicule\n2. Démontage de la roue\n3. Accès à l'étrier\n4. Retrait des anciennes plaquettes\n5. Installation des nouvelles\n\nPrécautions de sécurité importantes à respecter.",
                'category' => ArticleCategory::TUTORIAL,
                'tags' => ['freinage', 'plaquettes', 'entretien', 'sécurité'],
                'read_time' => 8
            ],
            [
                'title' => 'Entretien chaîne moto : guide complet',
                'summary' => 'Apprenez à entretenir correctement la chaîne de votre moto.',
                'content' => "L'entretien régulier de la chaîne est crucial pour la sécurité.\n\nMatériel nécessaire :\n- Nettoyant chaîne\n- Graisse spéciale\n- Brosse\n\nFréquence : tous les 500-1000 km selon usage.",
                'category' => ArticleCategory::MAINTENANCE,
                'tags' => ['moto', 'chaîne', 'entretien'],
                'read_time' => 6
            ],
            [
                'title' => 'Nouvelles normes Euro 7 : impact sur l\'automobile',
                'summary' => 'Découvrez les changements apportés par la norme Euro 7.',
                'content' => "Les nouvelles normes Euro 7 marquent une étape majeure.\n\nPrincipales nouveautés :\n- Réduction des émissions NOx\n- Tests en conditions réelles\n- Impact sur l'industrie automobile.",
                'category' => ArticleCategory::NEWS,
                'tags' => ['euro7', 'normes', 'environnement'],
                'read_time' => 12
            ],
            [
                'title' => 'Test : Michelin Pilot Sport 5 vs Continental SportContact 7',
                'summary' => 'Comparatif détaillé entre deux références du pneu sport.',
                'content' => "Comparatif après 10 000 km d'essais intensifs.\n\nPerformances sur sec : Michelin 9/10, Continental 8.5/10\nSur mouillé : Michelin 9.5/10, Continental 8/10\n\nVerdicht : Michelin l'emporte d'une courte tête.",
                'category' => ArticleCategory::REVIEW,
                'tags' => ['pneus', 'michelin', 'continental', 'test'],
                'read_time' => 15
            ],
            [
                'title' => 'Préparation moteur : Guide des stages 1, 2, 3',
                'summary' => 'Tout savoir sur les différents niveaux de préparation moteur.',
                'content' => "La préparation par stages permet une évolution progressive.\n\nStage 1 : Reprogrammation (+20-40ch)\nStage 2 : Modifs légères (+30-60ch)\nStage 3 : Préparation poussée (+50-150ch)\n\nRecommandations selon usage.",
                'category' => ArticleCategory::MODIFICATION,
                'tags' => ['préparation', 'moteur', 'stage', 'performance'],
                'read_time' => 18
            ]
        ];

        foreach ($articles as $articleData) {
            $author = $authors->random();
            
            Article::create([
                'id' => Str::uuid(),
                'author_id' => $author->id,
                'title' => $articleData['title'],
                'content' => $articleData['content'],
                'summary' => $articleData['summary'],
                'category' => $articleData['category'],
                'tags' => $articleData['tags'],
                'likes_count' => rand(10, 100),
                'views_count' => rand(500, 5000),
                'read_time' => $articleData['read_time'],
                'status' => ArticleStatus::PUBLISHED,
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        echo "✅ " . count($articles) . " articles créés avec succès !\n";
    }
}