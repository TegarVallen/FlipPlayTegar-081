<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    /**
     * GET /api/media
     * Query opsional: ?search=judul &type=film &genre=aksi &page=2
     */
    public function index(Request $request)
    {
        $media = Media::query()
            ->withCount('users')
            ->search($request->query('search'))
            ->ofType($request->query('type'))
            ->ofGenre($request->query('genre'))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return MediaResource::collection($media);
    }

    /**
     * GET /api/media/{media}
     * Detail media beserta pengguna yang memasukkannya ke koleksi (eager loading).
     */
    public function show(Media $media)
    {
        return new MediaResource($media->load('users')->loadCount('users'));
    }

    /**
     * POST /api/media  -> 201 Created
     */
    public function store(StoreMediaRequest $request)
    {
        $media = Media::create($request->validated());

        return (new MediaResource($media))->response()->setStatusCode(201);
    }

    /**
     * PATCH/PUT /api/media/{media}
     */
    public function update(StoreMediaRequest $request, Media $media)
    {
        $media->update($request->validated());

        return new MediaResource($media->loadCount('users'));
    }

    /**
     * DELETE /api/media/{media}
     * Baris pivot ikut terhapus otomatis (cascadeOnDelete).
     */
    public function destroy(Media $media)
    {
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus']);
    }
}
