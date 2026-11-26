<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    /** Jenis media yang diterima FlipPlay. */
    public const TYPES = ['film', 'series', 'anime', 'dokumenter'];

    // Nama tabel ditulis eksplisit agar tidak bergantung pada pluralisasi otomatis ("media").
    protected $table = 'media';

    protected $fillable = ['title', 'type', 'genre', 'release_year', 'description'];

    protected $casts = [
        'release_year' => 'integer',
    ];

    /**
     * Relasi many-to-many: satu Media bisa dikoleksi banyak User.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'media_user', 'media_id', 'user_id')
            ->withTimestamps();
    }

    /** Query scope: cari berdasarkan judul (?search=). */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn (Builder $q) => $q->where('title', 'like', "%{$term}%"));
    }

    /** Query scope: filter jenis (?type=). */
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn (Builder $q) => $q->where('type', $type));
    }

    /** Query scope: filter genre (?genre=). */
    public function scopeOfGenre(Builder $query, ?string $genre): Builder
    {
        return $query->when($genre, fn (Builder $q) => $q->where('genre', 'like', "%{$genre}%"));
    }
}
