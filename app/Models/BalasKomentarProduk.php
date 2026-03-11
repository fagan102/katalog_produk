<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalasKomentarProduk extends Model
{
    protected $table = 'balas_komentar_produk';

    protected $fillable = ['komentar_id', 'user_id', 'balasan'];

    public function komentar(): BelongsTo
    {
        return $this->belongsTo(KomentarProduk::class, 'komentar_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
