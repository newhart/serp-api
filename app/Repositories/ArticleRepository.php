<?php

namespace App\Repositories;

use App\Models\Article;
use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleRepository extends BaseRepository
{
    public function __construct(Article $model)
    {
        parent::__construct($model);
    }

    public function getPublishedArticles(array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->published()
            ->with(['author'])
            ->orderBy('published_at', 'desc');

        if (isset($filters['category'])) {
            $query->byCategory(ArticleCategory::from($filters['category']));
        }

        if (isset($filters['author_id'])) {
            $query->byAuthor($filters['author_id']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%')
                  ->orWhere('summary', 'like', '%' . $search . '%');
            });
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getArticlesByAuthor(int $authorId, array $filters = []): LengthAwarePaginator
    {
        $query = $this->model->byAuthor($authorId)
            ->orderBy('created_at', 'desc');

        if (isset($filters['status'])) {
            $query->where('status', ArticleStatus::from($filters['status']));
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getFeaturedArticles(int $limit = 5): Collection
    {
        return $this->model->published()
            ->with(['author'])
            ->where('views_count', '>=', 100)
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getRecentArticles(int $days = 30, int $limit = 10): Collection
    {
        return $this->model->published()
            ->recent($days)
            ->with(['author'])
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getPopularArticles(int $limit = 10): Collection
    {
        return $this->model->published()
            ->with(['author'])
            ->where('likes_count', '>=', 5)
            ->orderBy('likes_count', 'desc')
            ->limit($limit)
            ->get();
    }

    public function searchArticles(string $search): LengthAwarePaginator
    {
        return $this->model->published()
            ->where(function($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                      ->orWhere('content', 'like', '%' . $search . '%')
                      ->orWhere('summary', 'like', '%' . $search . '%');
            })
            ->with(['author'])
            ->orderBy('published_at', 'desc')
            ->paginate(15);
    }

    public function incrementViews(string $articleId): void
    {
        $article = $this->find($articleId);
        if ($article) {
            $article->incrementViews();
        }
    }

    public function publishArticle(string $articleId): bool
    {
        $article = $this->findOrFail($articleId);
        return $article->publish();
    }

    public function archiveArticle(string $articleId): bool
    {
        $article = $this->findOrFail($articleId);
        return $article->archive();
    }

    public function getArticlesByCategory(ArticleCategory $category, int $limit = 10): Collection
    {
        return $this->model->published()
            ->byCategory($category)
            ->with(['author'])
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
}