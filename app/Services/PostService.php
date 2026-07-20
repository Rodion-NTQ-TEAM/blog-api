<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;

class PostService
{
    /**
     * Создать новый пост
     */
    public function create(array $data, int $userId): Post
    {
        return Post::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'text' => $data['text'],
        ]);
    }

    /**
     * Получить все посты с фильтрацией, сортировкой и пагинацией
     */
    public function getAll(array $filters, int $limit = 10, int $offset = 0): array
    {
        $query = Post::with('user'); // подгружаем автора

        // Фильтрация по дате (от, до)
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Сортировка
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        // разрешим только безопасные поля для сортировки
        if (in_array($sortBy, ['created_at', 'title'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $total = $query->count();
        $items = $query->skip($offset)->take($limit)->get();

        return [
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'items' => $items,
        ];
    }

    /**
     * Получить посты текущего пользователя с фильтрацией и сортировкой
     */
    public function getMyPosts(int $userId, array $filters, int $limit = 10, int $offset = 0): array
    {
        $query = Post::where('user_id', $userId);

        // Фильтрация по дате
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        // Сортировка
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        if (in_array($sortBy, ['created_at', 'title'])) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $total = $query->count();
        $items = $query->skip($offset)->take($limit)->get();

        return [
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'items' => $items,
        ];
    }
}