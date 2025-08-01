<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use App\Repositories\PostRepository;
use App\Enums\PostType;
use App\Enums\PostCategory;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PostService extends BaseService
{
    public function __construct(
        private PostRepository $postRepository
    ) {}

    public function getFeed(array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->postRepository->getFeed($filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get feed', 'Post');
        }
    }

    public function createPost(array $data, User $author): Post
    {
        try {
            $data['author_id'] = $author->id;
            
            $post = $this->postRepository->create($data);
            
            $this->logSuccess('create', 'Post', $post->id);
            
            return $post;
        } catch (\Exception $e) {
            $this->handleException($e, 'create', 'Post');
        }
    }

    public function updatePost(string $id, array $data): Post
    {
        try {
            $post = $this->postRepository->findOrFail($id);
            
            $this->postRepository->update($post, $data);
            
            $this->logSuccess('update', 'Post', $id);
            
            return $post->fresh();
        } catch (\Exception $e) {
            $this->handleException($e, 'update', 'Post');
        }
    }

    public function deletePost(string $id): bool
    {
        try {
            $post = $this->postRepository->findOrFail($id);
            $result = $this->postRepository->delete($post);
            
            $this->logSuccess('delete', 'Post', $id);
            
            return $result;
        } catch (\Exception $e) {
            $this->handleException($e, 'delete', 'Post');
        }
    }

    public function getPost(string $id): Post
    {
        try {
            return $this->postRepository->findOrFail($id);
        } catch (\Exception $e) {
            $this->handleException($e, 'get', 'Post');
        }
    }

    public function getPopularPosts(int $days = 7, int $limit = 10): Collection
    {
        try {
            return $this->postRepository->getPopularPosts($days, $limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get popular posts', 'Post');
        }
    }

    public function getPostsByAuthor(int $authorId, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->postRepository->getPostsByAuthor($authorId, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'get posts by author', 'Post');
        }
    }

    public function searchPosts(string $search, array $filters = []): LengthAwarePaginator
    {
        try {
            return $this->postRepository->searchPosts($search, $filters);
        } catch (\Exception $e) {
            $this->handleException($e, 'search posts', 'Post');
        }
    }

    public function getDeals(int $limit = 20): Collection
    {
        try {
            return $this->postRepository->getDeals($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get deals', 'Post');
        }
    }

    public function getQuestions(int $limit = 20): Collection
    {
        try {
            return $this->postRepository->getQuestions($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get questions', 'Post');
        }
    }

    public function getTutorials(int $limit = 20): Collection
    {
        try {
            return $this->postRepository->getTutorials($limit);
        } catch (\Exception $e) {
            $this->handleException($e, 'get tutorials', 'Post');
        }
    }

    public function toggleLike(string $postId, User $user): bool
    {
        try {
            $liked = $this->postRepository->toggleLike($postId, $user->id);
            
            $this->logSuccess('toggle like', 'Post', $postId);
            
            return $liked;
        } catch (\Exception $e) {
            $this->handleException($e, 'toggle like', 'Post');
        }
    }

    public function isLikedByUser(string $postId, User $user): bool
    {
        try {
            return $this->postRepository->isLikedByUser($postId, $user->id);
        } catch (\Exception $e) {
            $this->handleException($e, 'check like', 'Post');
        }
    }

    public function addComment(string $postId, array $commentData, User $author): Comment
    {
        try {
            $commentData['post_id'] = $postId;
            $commentData['author_id'] = $author->id;
            
            $comment = Comment::create($commentData);
            
            // Incrémenter le compteur de commentaires du post
            $post = $this->postRepository->findOrFail($postId);
            $post->incrementComments();
            
            $this->logSuccess('add comment', 'Post', $postId);
            
            return $comment;
        } catch (\Exception $e) {
            $this->handleException($e, 'add comment', 'Post');
        }
    }
}