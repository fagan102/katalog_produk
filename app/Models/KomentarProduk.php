<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KomentarProduk extends Model
{
    protected $table = 'komentar_produk';

    protected $fillable =['produk_id', 'user_id', 'komentar'];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(BalasKomentarProduk::class, 'komentar_id')->orderBy('created_at','asc');;
    }
}
