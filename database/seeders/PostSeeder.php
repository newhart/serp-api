<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Enums\PostType;
use App\Enums\PostCategory;
use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            echo "❌ Aucun utilisateur trouvé. Exécutez d'abord UserSeeder.\n";
            return;
        }

        $posts = [
            // QUESTIONS
            [
                'content' => 'Salut la communauté ! J\'ai un problème avec ma Peugeot 308 de 2019. Depuis quelques jours, j\'entends un bruit métallique au freinage avant. Est-ce que quelqu\'un a déjà eu ce problème ? Mes plaquettes ont été changées il y a 6 mois seulement...',
                'type' => PostType::QUESTION,
                'category' => PostCategory::AUTO,
                'tags' => ['freinage', 'peugeot', 'bruit', 'diagnostic'],
                'location' => 'Lyon, France'
            ],
            [
                'content' => 'Besoin d\'aide pour ma Yamaha MT-07 ! Le moteur fait des à-coups à bas régime depuis le dernier entretien. J\'ai vérifié les bougies, elles semblent OK. Quelqu\'un aurait une idée ? Merci d\'avance !',
                'type' => PostType::QUESTION,
                'category' => PostCategory::MOTO,
                'tags' => ['yamaha', 'mt07', 'moteur', 'ralenti'],
                'location' => 'Marseille, France'
            ],
            [
                'content' => 'Question technique : quelle est la différence entre des amortisseurs à gaz et hydrauliques sur une BMW Serie 3 ? Je dois les remplacer et j\'hésite entre différentes marques. Vos expériences ?',
                'type' => PostType::QUESTION,
                'category' => PostCategory::AUTO,
                'tags' => ['suspension', 'bmw', 'amortisseurs', 'conseil']
            ],

            // RECOMMENDATIONS
            [
                'content' => 'Je recommande vivement les plaquettes Brembo pour tous ceux qui font de la conduite sportive ! Après 2 ans d\'utilisation intensive sur circuit, elles tiennent toujours parfaitement. Excellent rapport qualité/prix.',
                'type' => PostType::RECOMMENDATION,
                'category' => PostCategory::AUTO,
                'tags' => ['brembo', 'freinage', 'circuit', 'qualité'],
                'location' => 'Toulouse, France'
            ],
            [
                'content' => 'Pour les motards : je viens de monter des pneus Michelin Road 5 sur ma Honda CB650R. Adhérence exceptionnelle sur mouillé ! Parfait pour la conduite quotidienne et les sorties weekend.',
                'type' => PostType::RECOMMENDATION,
                'category' => PostCategory::MOTO,
                'tags' => ['michelin', 'pneus', 'adhérence', 'honda'],
                'location' => 'Nantes, France'
            ],

            // SHOWCASES
            [
                'content' => 'Fier de vous présenter ma restauration : Golf GTI MK2 de 1989 ! 18 mois de travail pour lui redonner sa splendeur d\'origine. Moteur refait, suspensions sport, et peinture fraîche. Elle rugit comme au premier jour ! 🚗',
                'type' => PostType::SHOWCASE,
                'category' => PostCategory::AUTO,
                'tags' => ['restauration', 'golf', 'gti', 'mk2', 'volkswagen'],
                'images' => [
                    'https://example.com/golf-gti-1.jpg',
                    'https://example.com/golf-gti-2.jpg',
                    'https://example.com/golf-gti-3.jpg'
                ],
                'product_name' => 'Golf GTI MK2',
                'product_brand' => 'Volkswagen',
                'product_model' => 'GTI',
                'product_year' => 1989,
                'product_condition' => 'reconditionné',
                'location' => 'Bordeaux, France'
            ],
            [
                'content' => 'Présentation de ma Kawasaki ZX-10R préparée pour la piste ! Échappement Akrapovic, suspensions Öhlins, et kit carénage racing. 200 chevaux de pur bonheur ! Qui vient rouler au Mans le weekend prochain ?',
                'type' => PostType::SHOWCASE,
                'category' => PostCategory::MOTO,
                'tags' => ['kawasaki', 'zx10r', 'piste', 'préparation', 'akrapovic'],
                'images' => ['https://example.com/kawasaki-zx10r.jpg'],
                'product_name' => 'ZX-10R Racing',
                'product_brand' => 'Kawasaki',
                'product_model' => 'ZX-10R',
                'product_year' => 2021,
                'product_condition' => 'neuf',
                'location' => 'Le Mans, France'
            ],

            // DEALS
            [
                'content' => 'BONNE AFFAIRE ! Kit de freinage complet Brembo à vendre. Disques + plaquettes pour BMW Serie 3 E90. Jamais montés, encore emballés. Prix public 450€, je cède à 300€. Cause : changement de voiture.',
                'type' => PostType::DEAL,
                'category' => PostCategory::AUTO,
                'tags' => ['brembo', 'freinage', 'bmw', 'occasion', 'kit'],
                'product_name' => 'Kit freinage Brembo',
                'product_brand' => 'Brembo',
                'product_price' => 300.00,
                'product_condition' => 'neuf',
                'location' => 'Paris, France'
            ],
            [
                'content' => 'Vends échappement Yoshimura R77 pour Yamaha R6 2017-2019. Son magnifique, gain de poids -3kg, facture d\'achat fournie. État impeccable, démonté lors d\'un retour stock. 800€ au lieu de 1200€ neuf !',
                'type' => PostType::DEAL,
                'category' => PostCategory::MOTO,
                'tags' => ['yoshimura', 'échappement', 'yamaha', 'r6'],
                'product_name' => 'Échappement Yoshimura R77',
                'product_brand' => 'Yoshimura',
                'product_price' => 800.00,
                'product_condition' => 'occasion',
                'location' => 'Nice, France'
            ],

            // TUTORIALS
            [
                'content' => 'TUTO : Comment purger son circuit de frein correctement 🔧\n\n1. Vérifiez le niveau de liquide de frein\n2. Commencez par la roue la plus éloignée du maître-cylindre\n3. Fixez un tuyau transparent sur le purgeur\n4. Demandez à quelqu\'un d\'appuyer sur la pédale\n5. Ouvrez le purgeur, refermez avant de relâcher\n6. Répétez jusqu\'à obtenir un liquide clair\n\nATTENTION : Toujours maintenir le niveau dans le bocal !',
                'type' => PostType::TUTORIAL,
                'category' => PostCategory::AUTO,
                'tags' => ['tutoriel', 'freinage', 'purge', 'entretien', 'sécurité'],
                'location' => 'Strasbourg, France'
            ],
            [
                'content' => 'GUIDE : Réglage de base d\'une suspension moto 🏍️\n\nPrécharge ressort :\n- Debout sur la moto, affaissement = 25-30% de la course\n\nDétente :\n- Commencer par la position médiane\n- Trop lent = rebond, trop rapide = instabilité\n\nCompression :\n- Régler selon le style de conduite\n- Route = plus souple, piste = plus ferme\n\nToujours noter les réglages de base avant modification !',
                'type' => PostType::TUTORIAL,
                'category' => PostCategory::MOTO,
                'tags' => ['suspension', 'réglage', 'moto', 'technique'],
                'location' => 'Montpellier, France'
            ]
        ];

        $createdPosts = [];

        foreach ($posts as $postData) {
            $author = $users->random();
            
            $post = Post::create([
                'id' => Str::uuid(),
                'author_id' => $author->id,
                'content' => $postData['content'],
                'type' => $postData['type'],
                'category' => $postData['category'],
                'images' => $postData['images'] ?? null,
                'tags' => $postData['tags'],
                'likes_count' => rand(5, 50),
                'comments_count' => rand(2, 15),
                'shares_count' => rand(0, 8),
                'location' => $postData['location'] ?? null,
                'product_name' => $postData['product_name'] ?? null,
                'product_brand' => $postData['product_brand'] ?? null,
                'product_model' => $postData['product_model'] ?? null,
                'product_year' => $postData['product_year'] ?? null,
                'product_price' => $postData['product_price'] ?? null,
                'product_condition' => $postData['product_condition'] ?? null,
                'is_active' => true,
            ]);

            $createdPosts[] = $post;
        }

        // Créer des commentaires pour les posts
        $comments = [
            'Merci pour le partage ! Très utile.',
            'J\'ai eu le même problème sur ma voiture, finalement c\'était les disques qui étaient voilés.',
            'Excellente explication, ça m\'a bien aidé !',
            'Tu as des photos du résultat ?',
            'Combien tu as payé pour les pièces ?',
            'Je recommande ce garage, très professionnel.',
            'Attention aux contrefaçons sur ce type de pièce !',
            'Super tuto, très clair et bien détaillé.',
            'Moi j\'utilise cette méthode depuis des années, ça marche parfaitement.',
            'Quelqu\'un connaît un bon mécanicien dans le secteur ?'
        ];

        foreach ($createdPosts as $post) {
            $numComments = rand(1, 5);
            
            for ($i = 0; $i < $numComments; $i++) {
                Comment::create([
                    'id' => Str::uuid(),
                    'post_id' => $post->id,
                    'author_id' => $users->random()->id,
                    'content' => $comments[array_rand($comments)],
                    'likes_count' => rand(0, 10),
                    'is_active' => true,
                ]);
            }
        }

        echo "✅ " . count($posts) . " posts et commentaires créés avec succès !\n";
    }
}