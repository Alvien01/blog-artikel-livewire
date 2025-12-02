<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategori extends Model
{
    use HasFactory;
    protected $fillable = [
        'sub_kategori',
        'slug'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'sub_kategori');
    }
}
