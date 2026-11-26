# FlipPlay REST API (Laravel 12)

Lanjutan FlipPlay dari Modul 3 (simulasi OOP terminal) menjadi REST API dengan Laravel 12 + MySQL.
Entitas: **Media** (film/series/anime/dokumenter) dan **Pengguna** (`users`), dihubungkan relasi
many-to-many `belongsToMany` lewat pivot table `media_user` (koleksi media milik pengguna).

## Setup

```bash
composer install
cp .env.example .env          # DB sudah diarahkan ke MySQL, database: flipplay
php artisan key:generate
```

Buat database `flipplay` lebih dulu (HeidiSQL / phpMyAdmin), lalu:

```bash
php artisan migrate:fresh --seed
php artisan serve
php artisan route:list --path=api
```

Base URL: `http://127.0.0.1:8000/api` — selalu kirim header `Accept: application/json`
(error `/api/*` tetap dibalas JSON walau header lupa dikirim).

## Endpoint

| Method | Endpoint | Keterangan | Status |
|---|---|---|---|
| GET | `/media` | Daftar media + pagination. Filter: `?search=judul&type=anime&genre=thriller&page=2` | 200 |
| GET | `/media/{id}` | Detail media + pengguna yang mengoleksinya | 200 / 404 |
| POST | `/media` | Tambah media (Form Request) | 201 / 422 |
| PATCH / PUT | `/media/{id}` | Ubah media (PATCH: field opsional) | 200 / 404 / 422 |
| DELETE | `/media/{id}` | Hapus media (pivot ikut terhapus) | 200 / 404 |
| GET | `/users` | Daftar pengguna + jumlah koleksi | 200 |
| GET | `/users/{id}` | Detail pengguna + koleksi media | 200 / 404 |
| GET | `/users/{id}/collection` | Koleksi media pengguna | 200 |
| POST | `/users/{id}/collection` | **Custom action** tambah media ke koleksi, body `{"media_id": 1}` | 201 / 409 / 422 |
| DELETE | `/users/{id}/collection/{media_id}` | **Custom action** hapus media dari koleksi | 200 / 404 |

Aturan validasi media: `title` wajib & unik, `type` ∈ `film, series, anime, dokumenter`, `genre` wajib,
`release_year` opsional (angka), `description` opsional.

## Pengujian

- **Postman**: import `FlipPlay.postman_collection.json` (berisi happy path & failure path, variabel `baseUrl`).
- **Otomatis**: `php artisan test` (memakai SQLite in-memory, tidak menyentuh database MySQL).

## Peta file (sesuai ketentuan Demo)

| Ketentuan | File |
|---|---|
| Migration + pivot | `database/migrations/2026_11_26_00000{1,2}_*.php` |
| Model & relasi belongsToMany | `app/Models/Media.php`, `app/Models/User.php` |
| CRUD Controller | `app/Http/Controllers/MediaController.php` |
| Form Request (422) | `app/Http/Requests/StoreMediaRequest.php`, `AddToCollectionRequest.php` |
| API Resource + whenLoaded | `app/Http/Resources/MediaResource.php`, `UserResource.php` |
| Custom action (attach/detach) | `app/Http/Controllers/UserController.php` |
| Routing | `routes/api.php` |
| Error JSON konsisten | `bootstrap/app.php` |
| Data dummy | `database/seeders/FlipPlaySeeder.php` |

> File bawaan starter Codelab perpustakaan (`Book`, `Member`, dst.) sengaja tidak diubah.
