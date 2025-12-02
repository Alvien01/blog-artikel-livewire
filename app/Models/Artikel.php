<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;
    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'meta_description',
        'kategori_id',
        'sub_kategori',
        'bahasa',
        'user_id',
        'gambar_artikel',
        'caption_gambar',
        'is_active',
        'views'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'bahasa' => 'integer'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function subKategori()
    {
        return $this->belongsTo(SubKategori::class, 'sub_kategori');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getGambarArtikelUrlAttribute()
    {
        if ($this->gambar_artikel) {
            return asset('storage/artikel/' . $this->gambar_artikel);
        }
        return asset('images/default-article.jpg');
    }
}
