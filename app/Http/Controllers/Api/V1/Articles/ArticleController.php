<?php

namespace App\Http\Controllers\Api\V1\Articles;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Articles\StoreArticleRequest;
use App\Http\Requests\Articles\UpdateArticleRequest;
use App\Http\Resources\ArticleResource;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ArticleController extends BaseApiController
{
    public function __construct(
        private ArticleService $articleService
    ) {}

    /**
     * Liste des articles publiés
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['category', 'author_id', 'search', 'per_page']);
        $articles = $this->articleService->getPublishedArticles($filters);
        
        return $this->paginatedResponse(
            ArticleResource::collection($articles),
            'Articles récupérés avec succès'
        );
    }

    /**
     * Créer un nouvel article
     */
    public function store(StoreArticleRequest $request): JsonResponse
    {
        $article = $this->articleService->createArticle($request->validated(), $request->user());
        
        return $this->successResponse(
            new ArticleResource($article),
            'Article créé avec succès',
            201
        );
    }

    /**
     * Afficher un article
     */
    public function show(string $id): JsonResponse
    {
        $article = $this->articleService->getArticle($id);
        
        return $this->successResponse(
            new ArticleResource($article->load('author')),
            'Article récupéré avec succès'
        );
    }

    /**
     * Mettre à jour un article
     */
    public function update(UpdateArticleRequest $request, string $id): JsonResponse
    {
        $article = $this->articleService->updateArticle($id, $request->validated());
        
        return $this->successResponse(
            new ArticleResource($article),
            'Article mis à jour avec succès'
        );
    }

    /**
     * Supprimer un article
     */
    public function destroy(string $id): JsonResponse
    {
        $this->articleService->deleteArticle($id);
        
        return $this->successResponse(null, 'Article supprimé avec succès');
    }

    /**
     * Articles en vedette
     */
    public function featured(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 5);
        $articles = $this->articleService->getFeaturedArticles($limit);
        
        return $this->successResponse(
            ArticleResource::collection($articles),
            'Articles en vedette récupérés avec succès'
        );
    }

    /**
     * Articles récents
     */
    public function recent(Request $request): JsonResponse
    {
        $days = $request->input('days', 30);
        $limit = $request->input('limit', 10);
        
        $articles = $this->articleService->getRecentArticles($days, $limit);
        
        return $this->successResponse(
            ArticleResource::collection($articles),
            'Articles récents récupérés avec succès'
        );
    }

    /**
     * Articles populaires
     */
    public function popular(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 10);
        $articles = $this->articleService->getPopularArticles($limit);
        
        return $this->successResponse(
            ArticleResource::collection($articles),
            'Articles populaires récupérés avec succès'
        );
    }

    /**
     * Articles par auteur
     */
    public function byAuthor(Request $request, int $authorId): JsonResponse
    {
        $filters = $request->only(['status', 'per_page']);
        $articles = $this->articleService->getArticlesByAuthor($authorId, $filters);
        
        return $this->paginatedResponse(
            ArticleResource::collection($articles),
            'Articles de l\'auteur récupérés avec succès'
        );
    }

    /**
     * Rechercher des articles
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->input('q');
        
        if (!$search) {
            return $this->errorResponse('Le terme de recherche est requis');
        }
        
        $articles = $this->articleService->searchArticles($search);
        
        return $this->paginatedResponse(
            ArticleResource::collection($articles),
            'Résultats de recherche récupérés avec succès'
        );
    }

    /**
     * Publier un article
     */
    public function publish(string $id): JsonResponse
    {
        $article = $this->articleService->publishArticle($id);
        
        return $this->successResponse(
            new ArticleResource($article),
            'Article publié avec succès'
        );
    }

    /**
     * Archiver un article
     */
    public function archive(string $id): JsonResponse
    {
        $article = $this->articleService->archiveArticle($id);
        
        return $this->successResponse(
            new ArticleResource($article),
            'Article archivé avec succès'
        );
    }
}