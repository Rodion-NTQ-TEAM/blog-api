<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostService $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Создать пост
     */
    public function store(StorePostRequest $request): JsonResponse
    {
        try {
            $post = $this->postService->create(
                $request->validated(),
                $request->user()->id
            );
            return response()->json($post, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Получить все посты (с фильтрацией, сортировкой, пагинацией)
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = (int)$request->input('limit', 10);
            $offset = (int)$request->input('offset', 0);
            $filters = $request->only(['date_from', 'date_to', 'sort_by', 'sort_direction']);

            $result = $this->postService->getAll($filters, $limit, $offset);
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Получить свои посты (текущего пользователя)
     */
    public function myPosts(Request $request): JsonResponse
    {
        try {
            $limit = (int)$request->input('limit', 10);
            $offset = (int)$request->input('offset', 0);
            $filters = $request->only(['date_from', 'date_to', 'sort_by', 'sort_direction']);

            $result = $this->postService->getMyPosts(
                $request->user()->id,
                $filters,
                $limit,
                $offset
            );
            return response()->json($result, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}