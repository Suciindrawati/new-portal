<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = News::with('user')->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'List Data News',
            'data' => $news,
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang Yang Kosong',
                'data' => $validator->errors(),
            ], 400);
        }

        $image = $request->file('image');
        $image->storeAs('news', $image->hashName(), 'public');

        $news = News::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'content' => $request->input('content'),
            'image' => $image->hashName(),
            'user_id' => Auth::id(),
        ]);

        if ($news) {
            return response()->json([
                'success' => true,
                'message' => 'News Berhasil Disimpan!',
                'data' => $news,
            ], 201);
        }

        return response()->json([
            'success' => false,
            'message' => 'News Gagal Disimpan!',
        ], 409);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $news = News::with(['user', 'comments.user'])->find($id);

        if ($news) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data News',
                'data' => $news,
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'News Tidak Ditemukan!',
        ], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        // Simple authorization check
        if ($news->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'content' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Silahkan Isi Bidang Yang Kosong',
                'data' => $validator->errors(),
            ], 400);
        }

        if ($request->hasFile('image')) {

            // upload new image
            $image = $request->file('image');
            $image->storeAs('news', $image->hashName(), 'public');

            // delete old image
            Storage::disk('public')->delete('news/' . $news->image);

            $news->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'content' => $request->input('content'),
                'image' => $image->hashName(),
            ]);

        } else {

            $news->update([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'content' => $request->input('content'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'News Berhasil Diupdate!',
            'data' => $news,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        if ($news->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        Storage::disk('public')->delete('news/' . $news->image);
        $news->delete();

        return response()->json([
            'success' => true,
            'message' => 'News Berhasil Dihapus!',
        ], 200);
    }

    /**
     * Get the image from storage.
     */
    public function getImage($filename)
    {
        $path = 'news/' . $filename;
        $disk = Storage::disk('public');

        if (!$disk->exists($path)) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        return redirect('/storage/news/' . $filename);
    }
}
