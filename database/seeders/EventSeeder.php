<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $organizer = User::where('email', 'admin@gmail.com')->firstOrFail();

        $events = [
            [
                'judul' => 'Konser Musik Rock',
                'deskripsi' => 'Nikmati malam penuh energi dengan band rock terkenal.',
                'tanggal_waktu' => '2024-08-15 19:00:00',
                'lokasi' => 'Stadion Utama',
                'kategori' => 'Konser',
                'gambar' => 'rock-concert.svg',
            ],
            [
                'judul' => 'Pameran Seni Kontemporer',
                'deskripsi' => 'Jelajahi karya seni modern dari seniman lokal dan internasional.',
                'tanggal_waktu' => '2024-09-10 10:00:00',
                'lokasi' => 'Galeri Seni Kota',
                'kategori' => 'Seminar',
                'gambar' => 'art-exhibition.svg',
            ],
            [
                'judul' => 'Festival Makanan Internasional',
                'deskripsi' => 'Cicipi berbagai hidangan lezat dari seluruh dunia.',
                'tanggal_waktu' => '2024-10-05 12:00:00',
                'lokasi' => 'Taman Kota',
                'kategori' => 'Workshop',
                'gambar' => 'food-festival.svg',
            ],
        ];

        foreach ($events as $event) {
            $kategori = Kategori::where('nama', $event['kategori'])->firstOrFail();
            unset($event['kategori']);

            Event::updateOrCreate(
                ['judul' => $event['judul']],
                array_merge($event, [
                    'user_id' => $organizer->id,
                    'kategori_id' => $kategori->id,
                ])
            );
        }
    }
}
