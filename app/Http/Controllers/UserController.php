<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddToCollectionRequest;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * GET /api/users
     */
    public function index()
    {
        return UserResource::collection(User::withCount('media')->orderBy('id')->paginate(10));
    }

    /**
     * GET /api/users/{user}
     * Detail pengguna beserta koleksi medianya.
     */
    public function show(User $user)
    {
        return new UserResource($user->load('media')->loadCount('media'));
    }

    /**
     * GET /api/users/{user}/collection
     * Menampilkan koleksi media milik pengguna.
     */
    public function collection(User $user)
    {
        return MediaResource::collection($user->media()->orderBy('media.id')->paginate(10));
    }

    /**
     * POST /api/users/{user}/collection   body: { "media_id": 1 }
     * Custom action: menambahkan media ke koleksi (attach pada pivot).
     *  - 201 jika berhasil
     *  - 409 jika media sudah ada di koleksi
     *  - 422 jika media_id tidak valid
     */
    public function addToCollection(AddToCollectionRequest $request, User $user)
    {
        $mediaId = (int) $request->validated('media_id');

        // Pola "baca -> cek -> ubah" dibungkus transaksi + lock agar dua request
        // bersamaan untuk pasangan yang sama tidak sama-sama lolos (lihat Modul 4.4).
        // Unique index (media_id, user_id) di pivot menjadi pengaman terakhir.
        return DB::transaction(function () use ($user, $mediaId) {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($user->media()->wherePivot('media_id', $mediaId)->exists()) {
                return response()->json(['message' => 'Media sudah ada di koleksi'], 409);
            }

            $user->media()->attach($mediaId);

            return response()->json([
                'message' => 'Media berhasil ditambahkan ke koleksi',
                'data'    => (new MediaResource(Media::findOrFail($mediaId)))->resolve(),
            ], 201);
        });
    }

    /**
     * DELETE /api/users/{user}/collection/{media}
     * Custom action: menghapus media dari koleksi (detach pada pivot).
     *  - 200 jika berhasil
     *  - 404 jika media tidak ada di koleksi pengguna
     */
    public function removeFromCollection(User $user, Media $media)
    {
        if (! $user->media()->wherePivot('media_id', $media->id)->exists()) {
            return response()->json(['message' => 'Media tidak ada di koleksi pengguna'], 404);
        }

        $user->media()->detach($media->id);

        return response()->json(['message' => 'Media berhasil dihapus dari koleksi']);
    }
}
