<?php

namespace App\Repositories;

use App\Models\Post;
use App\Enums\PostType;
use App\Enums\PostCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostRepository extends BaseRepository
{
    public function __construct(Post $model)
    {
        parent::__construct($model);
    }

    public function getFeed(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->query()
            ->with(['author', 'comments.author'])
            ->active()
            ->orderBy('created_at', 'desc');

        if (isset($filters['type'])) {
            $query->byType(PostType::from($filters['type']));
        }

        if (isset($filters['category'])) {
            $query->byCategory(PostCategory::from($filters['category']));
        }

        if (isset($filters['author_id'])) {
            $query->byAuthor($filters['author_id']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where('content', 'like', '%' . $search . '%');
        }

        return $query->paginate($filters['per_page'] ?? 20);
    }

    public function getPopularPosts(int $days = 7, int $limit = 10): Collection
    {
        return $this->model->active()
            ->recent($days)
            ->popular()
            ->with(['author'])
            ->orderBy('likes_count', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getPostsByAuthor(int $authorId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->byAuthor($authorId)
            ->active()
            ->orderBy('created_at', 'desc');

        if (isset($filters['type'])) {
            $query->byType(PostType::from($filters['type']));
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function searchPosts(string $search, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->active()
            ->where('content', 'like', '%' . $search . '%')
            ->with(['author'])
            ->orderBy('created_at', 'desc');

        if (isset($filters['category'])) {
            $query->byCategory(PostCategory::from($filters['category']));
        }

        if (isset($filters['type'])) {
            $query->byType(PostType::from($filters['type']));
        }

        return $query->paginate($filters['per_page'] ?? 20);
    }

    public function getDeals(int $limit = 20): Collection
    {
        return $this->model->active()
            ->byType(PostType::DEAL)
            ->whereNotNull('product_price')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getQuestions(int $limit = 20): Collection
    {
        return $this->model->active()
            ->byType(PostType::QUESTION)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getTutorials(int $limit = 20): Collection
    {
        return $this->model->active()
            ->byType(PostType::TUTORIAL)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function toggleLike(string $postId, int $userId): bool
    {
        $post = $this->findOrFail($postId);
        
        $like = $post->likes()->where('user_id', $userId)->first();
        
        if ($like) {
            $like->delete();
            return false; // Unlike
        } else {
            $post->likes()->create(['user_id' => $userId]);
            return true; // Like
        }
    }

    public function isLikedByUser(string $postId, int $userId): bool
    {
        return $this->model->find($postId)?->isLikedBy(app(User::class)->find($userId)) ?? false;
    }
}