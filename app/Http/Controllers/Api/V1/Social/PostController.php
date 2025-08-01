<?php

namespace App\Http\Controllers\Api\V1\Social;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Requests\Social\StorePostRequest;
use App\Http\Requests\Social\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Http\Resources\CommentResource;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends BaseApiController
{
    public function __construct(
        private PostService $postService
    ) {}

    /**
     * Feed des posts
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['type', 'category', 'author_id', 'search', 'per_page']);
        $posts = $this->postService->getFeed($filters);
        
        return $this->paginatedResponse(
            PostResource::collection($posts),
            'Feed récupéré avec succès'
        );
    }

    /**
     * Créer un nouveau post
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $this->postService->createPost($request->validated(), $request->user());
        
        return $this->successResponse(
            new PostResource($post),
            'Post créé avec succès',
            201
        );
    }

    /**
     * Afficher un post
     */
    public function show(string $id): JsonResponse
    {
        $post = $this->postService->getPost($id);
        
        return $this->successResponse(
            new PostResource($post->load(['author', 'comments.author'])),
            'Post récupéré avec succès'
        );
    }

    /**
     * Mettre à jour un post
     */
    public function update(UpdatePostRequest $request, string $id): JsonResponse
    {
        $post = $this->postService->updatePost($id, $request->validated());
        
        return $this->successResponse(
            new PostResource($post),
            'Post mis à jour avec succès'
        );
    }

    /**
     * Supprimer un post
     */
    public function destroy(string $id): JsonResponse
    {
        $this->postService->deletePost($id);
        
        return $this->successResponse(null, 'Post supprimé avec succès');
    }

    /**
     * Posts populaires
     */
    public function popular(Request $request): JsonResponse
    {
        $days = $request->input('days', 7);
        $limit = $request->input('limit', 10);
        
        $posts = $this->postService->getPopularPosts($days, $limit);
        
        return $this->successResponse(
            PostResource::collection($posts),
            'Posts populaires récupérés avec succès'
        );
    }

    /**
     * Posts par auteur
     */
    public function byAuthor(Request $request, int $authorId): JsonResponse
    {
        $filters = $request->only(['type', 'per_page']);
        $posts = $this->postService->getPostsByAuthor($authorId, $filters);
        
        return $this->paginatedResponse(
            PostResource::collection($posts),
            'Posts de l\'auteur récupérés avec succès'
        );
    }

    /**
     * Rechercher des posts
     */
    public function search(Request $request): JsonResponse
    {
        $search = $request->input('q');
        $filters = $request->only(['category', 'type', 'per_page']);
        
        if (!$search) {
            return $this->errorResponse('Le terme de recherche est requis');
        }
        
        $posts = $this->postService->searchPosts($search, $filters);
        
        return $this->paginatedResponse(
            PostResource::collection($posts),
            'Résultats de recherche récupérés avec succès'
        );
    }

    /**
     * Deals
     */
    public function deals(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 20);
        $posts = $this->postService->getDeals($limit);
        
        return $this->successResponse(
            PostResource::collection($posts),
            'Deals récupérés avec succès'
        );
    }

    /**
     * Questions
     */
    public function questions(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 20);
        $posts = $this->postService->getQuestions($limit);
        
        return $this->successResponse(
            PostResource::collection($posts),
            'Questions récupérées avec succès'
        );
    }

    /**
     * Tutoriels
     */
    public function tutorials(Request $request): JsonResponse
    {
        $limit = $request->input('limit', 20);
        $posts = $this->postService->getTutorials($limit);
        
        return $this->successResponse(
            PostResource::collection($posts),
            'Tutoriels récupérés avec succès'
        );
    }

    /**
     * Liker/unliker un post
     */
    public function toggleLike(string $id): JsonResponse
    {
        $liked = $this->postService->toggleLike($id, auth()->user());
        
        return $this->successResponse([
            'liked' => $liked,
            'message' => $liked ? 'Post liké' : 'Like retiré'
        ]);
    }

    /**
     * Ajouter un commentaire
     */
    public function addComment(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id'
        ]);
        
        $comment = $this->postService->addComment($id, $request->only(['content', 'parent_id']), auth()->user());
        
        return $this->successResponse(
            new CommentResource($comment->load('author')),
            'Commentaire ajouté avec succès',
            201
        );
    }
}