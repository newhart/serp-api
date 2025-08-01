<?php

namespace App\Services;

use App\Models\Article;
use App\Models\User;
use App\Repositories\ArticleRepository;
use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ArticleService extends BaseService
{
    public function __construct(
        private ArticleRepository $articleRepository
    ) {}

    public function getPublishedArticles(array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->articleRepository->getPublishedArticles($filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get published articles', 'Article');
        }
    }

    public function createArticle(array $data, User $author): Article
    {
        try {
            $data['author_id'] = $author->id;
            $data['status'] = ArticleStatus::DRAFT;
            
            // Calculer le temps de lecture estimé
            if (isset($data['content'])) {
                $data['read_time'] = $this->calculateReadTime($data['content']);
            }
            
            $article = $this->articleRepository->create($data);
            
            $this->logSuccess('create', 'Article', $article->id);
            
            return $article;
        } catch (\Exception $e) {
            $this->handleException($e, 'create', 'Article');
        }
    }

    public function updateArticle(string $id, array $data): Article
    {
        try {
            $article = $this->articleRepository->findOrFail($id);
            
            // Recalculer le temps de lecture si le contenu a changé
            if (isset($data['content'])) {
                $data['read_time'] = $this->calculateReadTime($data['content']);
            }
            
            $this->articleRepository->update($article, $data);
            
            $this->logSuccess('update', 'Article', $id);
            
            return $article->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update', 'Article');
        }
    }

    public function deleteArticle(string $id): bool
    {
        try {
            $article = $this->articleRepository->findOrFail($id);
            $result = $this->articleRepository->delete($article);
            
            $this->logSuccess('delete', 'Article', $id);
            
            return $result;
        } catch (\Exception $e) {
            $this->handleException($e, 'delete', 'Article');
        }
    }

    public function getArticle(string $id): Article
    {
        try {
            $article = $this->articleRepository->findOrFail($id);
            
            // Incrémenter le compteur de vues
            $this->articleRepository->incrementViews($id);
            
            return $article;
        } catch (\Exception $e) {
            $this->handleException($e, 'get', 'Article');
        }
    }

    public function publishArticle(string $id): Article
    {
        try {
            $this->articleRepository->publishArticle($id);
            
            $this->logSuccess('publish', 'Article', $id);
            
            return $this->articleRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'publish', 'Article');
        }
    }

    public function archiveArticle(string $id): Article
    {
        try {
            $this->articleRepository->archiveArticle($id);
            
            $this->logSuccess('archive', 'Article', $id);
            
            return $this->articleRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'archive', 'Article');
        }
    }

    public function getArticlesByAuthor(int $authorId, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->articleRepository->getArticlesByAuthor($authorId, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get articles by author', 'Article');
        }
    }

    public function getFeaturedArticles(int $limit = 5): Collection
    {
        try {
            return $this->articleRepository->getFeaturedArticles($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get featured articles', 'Article');
        }
    }

    public function getRecentArticles(int $days = 30, int $limit = 10): Collection
    {
        try {
            return $this->articleRepository->getRecentArticles($days, $limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get recent articles', 'Article');
        }
    }

    public function getPopularArticles(int $limit = 10): Collection
    {
        try {
            return $this->articleRepository->getPopularArticles($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get popular articles', 'Article');
        }
    }

    public function searchArticles(string $search): LengthAwarePaginator
    {
        try {
            return $this->articleRepository->searchArticles($search);
        } catch (\Exception $e) {
            $this->handleException($e, 'search articles', 'Article');
        }
    }

    public function getArticlesByCategory(ArticleCategory $category, int $limit = 10): Collection
    {
        try {
            return $this->articleRepository->getArticlesByCategory($category, $limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get articles by category', 'Article');
        }
    }

    private function calculateReadTime(string $content): int
    {
        // Moyenne de 200 mots par minute
        $wordCount = str_word_count(strip_tags($content));
        return max(1, ceil($wordCount / 200));
    }
}