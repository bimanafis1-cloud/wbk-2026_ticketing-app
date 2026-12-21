<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'kategori_id',
        'gambar',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    protected $appends = ['gambar_url'];

    public function getGambarUrlAttribute(): string
    {
        if (filter_var($this->gambar, FILTER_VALIDATE_URL)) {
            return $this->gambar;
        }

        $fileName = $this->gambar ? basename(str_replace('\\', '/', $this->gambar)) : null;

        if ($fileName && file_exists(public_path('images/events/' . $fileName))) {
            return asset('images/events/' . $fileName);
        }

        $fallbacks = [
            'Konser Musik Rock' => 'rock-concert.svg',
            'Pameran Seni Kontemporer' => 'art-exhibition.svg',
            'Festival Makanan Internasional' => 'food-festival.svg',
        ];

        $fallback = $fallbacks[$this->judul] ?? 'rock-concert.svg';

        return asset('images/events/' . $fallback);
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}