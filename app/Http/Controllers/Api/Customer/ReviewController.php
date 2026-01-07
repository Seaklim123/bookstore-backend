<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        // Check if user already reviewed this book
        $existingReview = Review::where('user_id', $request->user()->id)
            ->where('book_id', $request->book_id)
            ->first();

        if ($existingReview) {
            return response()->json(['message' => 'You have already reviewed this book'], 400);
        }

        $review = Review::create([
            'user_id' => $request->user()->id,
            'book_id' => $request->book_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return response()->json($review->load('user', 'book'), 201);
    }
    public function myReviews(Request $request)
    {
        $reviews = Review::where('user_id', $request->user()->id)
            ->with('book')
            ->latest()
            ->paginate(10);

        return response()->json($reviews);
    }
}
