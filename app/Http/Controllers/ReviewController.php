<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Admin-side CRUD for client reviews.
 * The public website reads reviews through HomeController
 */
class ReviewController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Review::latestFirst()->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);

        // Confirms the client agreed to have their words shown publicly.
        $request->validate(['consent' => ['accepted']], [
            'consent.accepted' => 'Please confirm the client has agreed to their review being published.',
        ]);

        $review = Review::create($data);

        return response()->json($review, 201);
    }

    public function update(Request $request, Review $review): JsonResponse
    {
        $review->update($this->validated($request));

        return response()->json($review->fresh());
    }

    public function destroy(Review $review): JsonResponse
    {
        $review->delete();

        return response()->json(['message' => 'Review deleted.']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_name'  => ['required', 'string', 'max:100'],
            'service'      => ['nullable', 'string', 'max:120'],
            'rating'       => ['required', 'integer', 'between:1,5'],
            'comment'      => ['required', 'string', 'max:2000'],
            'reviewed_at'  => ['nullable', 'date'],
            'is_published' => ['boolean'],
        ]);
    }
}