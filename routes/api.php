<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Auth\AuthController;

use App\Http\Controllers\Api\V1\Products\ProductController;
use App\Http\Controllers\Api\V1\Orders\OrderController;
use App\Http\Controllers\Api\V1\Social\PostController;
use App\Http\Controllers\Api\V1\Articles\ArticleController;
use App\Http\Controllers\Api\V1\Promotions\PromotionController;
use App\Http\Controllers\Api\V1\Deliveries\DeliveryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API V1 Routes
Route::prefix('v1')->name('api.v1.')->group(function () {
    
    
    // Routes publiques (sans authentification)
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset-password');
    });

    // Routes publiques pour consultation
    Route::prefix('public')->name('public.')->group(function () {
        // Produits publics
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
        Route::get('/products/category/{category}', [ProductController::class, 'byCategory'])->name('products.by-category');
        Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
        
        // Articles publics
        Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
        Route::get('/articles/featured', [ArticleController::class, 'featured'])->name('articles.featured');
        Route::get('/articles/recent', [ArticleController::class, 'recent'])->name('articles.recent');
        Route::get('/articles/popular', [ArticleController::class, 'popular'])->name('articles.popular');
        Route::get('/articles/search', [ArticleController::class, 'search'])->name('articles.search');
        
        // Posts publics
        Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
        Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
        Route::get('/posts/deals', [PostController::class, 'deals'])->name('posts.deals');
        Route::get('/posts/questions', [PostController::class, 'questions'])->name('posts.questions');
        Route::get('/posts/tutorials', [PostController::class, 'tutorials'])->name('posts.tutorials');
        Route::get('/posts/popular', [PostController::class, 'popular'])->name('posts.popular');
        Route::get('/posts/search', [PostController::class, 'search'])->name('posts.search');
        
        // Tracking de livraisons
        Route::post('/track', [DeliveryController::class, 'track'])->name('track');
    });

    // Routes authentifiées
    Route::middleware('auth:sanctum')->group(function () {
        
        // Routes d'authentification (utilisateur connecté)
        Route::prefix('auth')->name('auth.')->group(function () {
            Route::get('/me', [AuthController::class, 'me'])->name('me');
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::post('/refresh', [AuthController::class, 'refresh'])->name('refresh');
        });

        // Routes communes à tous les utilisateurs authentifiés
        Route::prefix('user')->name('user.')->group(function () {
            // Profil utilisateur
            // Route::get('/profile', [UserController::class, 'profile'])->name('profile');
            // Route::put('/profile', [UserController::class, 'updateProfile'])->name('update-profile');
            
            // Posts sociaux
            Route::prefix('posts')->name('posts.')->group(function () {
                Route::get('/', [PostController::class, 'index'])->name('index');
                Route::post('/', [PostController::class, 'store'])->name('store');
                Route::get('/{post}', [PostController::class, 'show'])->name('show');
                Route::put('/{post}', [PostController::class, 'update'])->name('update');
                Route::delete('/{post}', [PostController::class, 'destroy'])->name('destroy');
                Route::post('/{post}/like', [PostController::class, 'toggleLike'])->name('like');
                Route::post('/{post}/comments', [PostController::class, 'addComment'])->name('comments.store');
                Route::get('/author/{author}', [PostController::class, 'byAuthor'])->name('by-author');
            });
            
            // Articles
            Route::prefix('articles')->name('articles.')->group(function () {
                Route::get('/', [ArticleController::class, 'index'])->name('index');
                Route::post('/', [ArticleController::class, 'store'])->name('store');
                Route::get('/{article}', [ArticleController::class, 'show'])->name('show');
                Route::put('/{article}', [ArticleController::class, 'update'])->name('update');
                Route::delete('/{article}', [ArticleController::class, 'destroy'])->name('destroy');
                Route::post('/{article}/publish', [ArticleController::class, 'publish'])->name('publish');
                Route::post('/{article}/archive', [ArticleController::class, 'archive'])->name('archive');
                Route::get('/author/{author}', [ArticleController::class, 'byAuthor'])->name('by-author');
            });
        });

        // Routes CLIENT
        Route::middleware('role:CLIENT')->prefix('client')->name('client.')->group(function () {
            // Commandes
            Route::prefix('orders')->name('orders.')->group(function () {
                Route::get('/', [OrderController::class, 'index'])->name('index');
                Route::post('/', [OrderController::class, 'store'])->name('store');
                Route::get('/{order}', [OrderController::class, 'show'])->name('show');
                Route::put('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
            });
            
            // Panier
            // Route::prefix('cart')->name('cart.')->group(function () {
            //     Route::get('/', [CartController::class, 'index'])->name('index');
            //     Route::post('/', [CartController::class, 'store'])->name('store');
            //     Route::put('/{item}', [CartController::class, 'update'])->name('update');
            //     Route::delete('/{item}', [CartController::class, 'destroy'])->name('destroy');
            // });
        });

        // Routes VENDEUR
        Route::middleware('role:VENDEUR')->prefix('seller')->name('seller.')->group(function () {
            // Gestion des produits
            Route::apiResource('products', ProductController::class);
            
            // Gestion des commandes vendeur
            Route::prefix('orders')->name('orders.')->group(function () {
                Route::get('/', [OrderController::class, 'index'])->name('index');
                Route::get('/{order}', [OrderController::class, 'show'])->name('show');
                Route::put('/{order}/status', [OrderController::class, 'updateStatus'])->name('update-status');
            });
            
            // Gestion des promotions
            Route::prefix('promotions')->name('promotions.')->group(function () {
                Route::get('/', [PromotionController::class, 'index'])->name('index');
                Route::post('/', [PromotionController::class, 'store'])->name('store');
                Route::get('/{promotion}', [PromotionController::class, 'show'])->name('show');
                Route::put('/{promotion}', [PromotionController::class, 'update'])->name('update');
                Route::delete('/{promotion}', [PromotionController::class, 'destroy'])->name('destroy');
                Route::get('/stats/overview', [PromotionController::class, 'stats'])->name('stats');
                Route::get('/expiring/soon', [PromotionController::class, 'expiring'])->name('expiring');
            });
            
            // Statistiques vendeur
            Route::get('/stats', [OrderController::class, 'stats'])->name('stats');
        });

        // Routes TRANSPORTEUR
        Route::middleware('role:TRANSPORTEUR')->prefix('transporter')->name('transporter.')->group(function () {
            // Gestion des livraisons
            Route::prefix('deliveries')->name('deliveries.')->group(function () {
                Route::get('/', [DeliveryController::class, 'index'])->name('index');
                Route::get('/pending', [DeliveryController::class, 'pending'])->name('pending');
                Route::get('/in-progress', [DeliveryController::class, 'inProgress'])->name('in-progress');
                Route::get('/{delivery}', [DeliveryController::class, 'show'])->name('show');
                Route::post('/{delivery}/assign', [DeliveryController::class, 'assign'])->name('assign');
                Route::post('/{delivery}/pickup', [DeliveryController::class, 'confirmPickup'])->name('pickup');
                Route::post('/{delivery}/transit', [DeliveryController::class, 'markInTransit'])->name('transit');
                Route::post('/{delivery}/deliver', [DeliveryController::class, 'confirmDelivery'])->name('deliver');
                Route::post('/{delivery}/failed', [DeliveryController::class, 'markFailed'])->name('failed');
                Route::put('/{delivery}/status', [DeliveryController::class, 'updateStatus'])->name('update-status');
            });
            
            // Statistiques transporteur
            Route::get('/stats', [DeliveryController::class, 'stats'])->name('stats');
        });

        // Routes MECANICIEN
        Route::middleware('role:MECANICIEN')->prefix('mechanic')->name('mechanic.')->group(function () {
            // Services proposés
            // Route::apiResource('services', MechanicServiceController::class);
            
            // Conseils techniques via articles
            Route::prefix('articles')->name('articles.')->group(function () {
                Route::get('/', [ArticleController::class, 'byAuthor'])->name('index');
                Route::post('/', [ArticleController::class, 'store'])->name('store');
            });
        });

        // Routes GARAGE
        Route::middleware('role:GARAGE')->prefix('garage')->name('garage.')->group(function () {
            // Gestion des services
            // Route::apiResource('services', GarageServiceController::class);
            
            // Gestion des employés
            // Route::apiResource('staff', StaffController::class);
            
            // Inventaire
            // Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
            // Route::post('/inventory', [InventoryController::class, 'update'])->name('inventory.update');
        });

        // Routes GROSSISTE
        Route::middleware('role:GROSSISTE')->prefix('wholesaler')->name('wholesaler.')->group(function () {
            // Gestion des produits en gros
            Route::prefix('products')->name('products.')->group(function () {
                Route::get('/', [ProductController::class, 'index'])->name('index');
                Route::post('/bulk', [ProductController::class, 'bulkCreate'])->name('bulk');
            });
            
            // Gestion des promotions en gros
            Route::prefix('promotions')->name('promotions.')->group(function () {
                Route::get('/', [PromotionController::class, 'index'])->name('index');
                Route::post('/', [PromotionController::class, 'store'])->name('store');
            });
        });

        // Routes PARTICULIER
        Route::middleware('role:PARTICULIER')->prefix('individual')->name('individual.')->group(function () {
            // Annonces particuliers via posts
            Route::prefix('listings')->name('listings.')->group(function () {
                Route::get('/', [PostController::class, 'byAuthor'])->name('index');
                Route::post('/', [PostController::class, 'store'])->name('store');
            });
            
            // Messages/discussions
            // Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
            // Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
        });

        // Routes communes pour promotions (validation, application)
        Route::prefix('promotions')->name('promotions.')->group(function () {
            Route::get('/active', [PromotionController::class, 'active'])->name('active');
            Route::post('/validate-code', [PromotionController::class, 'validateCode'])->name('validate-code');
            Route::post('/{promotion}/apply', [PromotionController::class, 'apply'])->name('apply');
            Route::get('/applicable', [PromotionController::class, 'applicable'])->name('applicable');
        });

        // Routes communes pour produits (consultation avec auth)
        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/featured', [ProductController::class, 'featured'])->name('featured');
            Route::get('/promo', [ProductController::class, 'promo'])->name('promo');
            Route::get('/user/{user}', [ProductController::class, 'byUser'])->name('by-user');
            Route::get('/{product}', [ProductController::class, 'show'])->name('show');
            Route::get('/{product}/related', [ProductController::class, 'related'])->name('related');
            Route::post('/{product}/check-stock', [ProductController::class, 'checkStock'])->name('check-stock');
            Route::post('/{product}/review', [ProductController::class, 'addReview'])->name('add-review');
        });
    });
});