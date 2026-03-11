<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = ['nama', 'deskripsi', 'harga', 'stok', 'foto'];

    public function komentar(): HasMany
    {
        return $this->hasMany(KomentarProduk::class, 'produk_id')->orderBy('created_at','asc');;
    }
}
