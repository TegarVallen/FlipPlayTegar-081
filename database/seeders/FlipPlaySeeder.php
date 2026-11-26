<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class FlipPlaySeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'Budi Santoso', 'email' => 'budi@flipplay.test'],
            ['name' => 'Siti Aminah',  'email' => 'siti@flipplay.test'],
            ['name' => 'Alip Pratama', 'email' => 'alip@flipplay.test'],
        ])->map(fn ($u) => User::create($u + ['password' => 'password']));

        $media = collect([
            ['title' => 'Interstellar',            'type' => 'film',       'genre' => 'Sci-Fi',    'release_year' => 2014, 'description' => 'Misi menembus lubang cacing demi menyelamatkan umat manusia.'],
            ['title' => 'Parasite',                'type' => 'film',       'genre' => 'Thriller',  'release_year' => 2019, 'description' => 'Kisah dua keluarga dengan kelas sosial yang berbeda.'],
            ['title' => 'Laskar Pelangi',          'type' => 'film',       'genre' => 'Drama',     'release_year' => 2008, 'description' => 'Perjuangan sepuluh anak Belitung mengejar pendidikan.'],
            ['title' => 'Breaking Bad',            'type' => 'series',     'genre' => 'Crime',     'release_year' => 2008, 'description' => 'Guru kimia yang terjun ke dunia narkotika.'],
            ['title' => 'Stranger Things',         'type' => 'series',     'genre' => 'Fantasy',   'release_year' => 2016, 'description' => 'Anak-anak kota kecil menghadapi dimensi lain.'],
            ['title' => 'Attack on Titan',         'type' => 'anime',      'genre' => 'Action',    'release_year' => 2013, 'description' => 'Umat manusia bertahan di balik tembok raksasa.'],
            ['title' => 'Your Name',               'type' => 'anime',      'genre' => 'Romance',   'release_year' => 2016, 'description' => 'Dua remaja yang tertukar tubuh lintas jarak dan waktu.'],
            ['title' => 'Death Note',              'type' => 'anime',      'genre' => 'Thriller',  'release_year' => 2006, 'description' => 'Buku catatan yang dapat membunuh siapa pun.'],
            ['title' => 'Planet Earth II',         'type' => 'dokumenter', 'genre' => 'Alam',      'release_year' => 2016, 'description' => 'Keindahan satwa liar dari berbagai penjuru bumi.'],
            ['title' => 'Our Planet',              'type' => 'dokumenter', 'genre' => 'Alam',      'release_year' => 2019, 'description' => 'Dampak perubahan iklim terhadap ekosistem dunia.'],
        ])->map(fn ($m) => Media::create($m));

        // Koleksi awal pengguna (isi pivot media_user)
        $users[0]->media()->attach([$media[0]->id, $media[3]->id, $media[5]->id]);
        $users[1]->media()->attach([$media[0]->id, $media[1]->id, $media[6]->id]);
        $users[2]->media()->attach([$media[5]->id, $media[7]->id]);
    }
}
