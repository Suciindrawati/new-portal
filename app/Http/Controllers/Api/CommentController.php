<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Comments are usually fetched via News, but we can list them if needed
        $query = Comment::with('user')->latest();

        if ($request->has('news_id')) {
            $query->where('news_id', $request->news_id);
        }

        $comments = $query->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List Data Comment',
            'data' => $comments,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'news_id' => 'required|exists:news,id',
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang Yang Kosong',
                'data' => $validator->errors(),
            ], 400);
        }

        $comment = Comment::create([
            'news_id' => $request->news_id,
            'content' => $request->input('content'),
            'user_id' => Auth::id(),
        ]);

        if ($comment) {
            $comment->load('user');
            return response()->json([
                'success' => true,
                'message' => 'Comment Berhasil Disimpan!',
                'data' => $comment,
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'Comment Gagal Disimpan!',
        ], 409);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang Yang Kosong',
                'data' => $validator->errors(),
            ], 400);
        }

        $comment->update([
            'content' => $request->input('content'),
        ]);

        $comment->load('user');

        return response()->json([
            'success' => true,
            'message' => 'Comment Berhasil Diupdate!',
            'data' => $comment,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Comment Berhasil Dihapus!',
        ], 200);
    }
}
