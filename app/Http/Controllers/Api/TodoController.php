<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $request->user()->todos();

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'completed') {
                $query->completed();
            } elseif ($request->status === 'pending') {
                $query->pending();
            }
        }

        //Sort by due_date
        $query->orderBy('due_date', 'asc')->orderBy('created_at', 'desc');

        $todos = $query->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar todo',
            'data' => $todos
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date|after_or_equal:today',
        ]);

        $todo = $request->user()->todos()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil ditambahkan',
            'data' => $todo,
        ], 201);
    }

    /** 
     * GET /api/todos/{id}
     * Detail todo
     */
    public function show(Request $request, $id): JsonResponse
    {
        $todo = $request->user()->todos()->findOrFail($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail todo',
            'data' => $todo,
        ]);
    }

    /**
     * PUT /api/todos/{id}
     * Update todo
     */
    public function update(Request $request, $id): JsonResponse
    {
        $todo = $request->user()->todos()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'sometimes|boolean',
            'due_date' => 'nullable|date',
        ]);

        $todo->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil diperbarui',
            'data' => $todo,
        ]);
    }

    /**
     * DELETE /api/todos/{id}
     * Delete todo
     */
    public function destroy(Request $request, $id): JsonResponse
    {
        $todo = $request->user()->todos()->findOrFail($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan',
            ], 404);
        }

        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Todo berhasil dihapus',
        ]);
    }

    /**
     * PATCH /api/todos/{id}/toggle
     * Toggle completed status
     */
    public function toggle(Request $request, $id): JsonResponse
    {
        $todo = $request->user()->todos()->find($id);

        if (!$todo) {
            return response()->json([
                'success' => false,
                'message' => 'Todo tidak ditemukan',
            ], 404);
        }

        $todo->update([
            'is_completed' => !$todo->is_completed,
        ]);

        $status = $todo->is_completed ? 'selesai' : 'belum selesai';

        return response()->json([
            'success' => true,
            'message' => "Todo ditandai sebagai {$status}",
            'data' => $todo,
        ]);
    }

}
