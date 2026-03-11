<?php

namespace App\Http\Controllers;

use App\Models\KomentarProduk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request, Produk $produk)
    {
        $validated = $request->validateWithBag('comment', [
            'komentar' => 'required|string|max:2000',
        ]);

        $produk->komentar()->create([
            'user_id' => Auth::id(),
            'komentar' => $validated['komentar'],
        ]);

        return redirect()
            ->to(route('produk.show', $produk).'#komentar-panel')
            ->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function reply(Request $request, KomentarProduk $komentar)
    {
        $validated = $request->validateWithBag('reply', [
            'balasan' => 'required|string|max:2000',
        ]);

        $komentar->balasan()->create([
            'user_id' => Auth::id(),
            'balasan' => $validated['balasan'],
        ]);

        return redirect()
            ->to(route('produk.show', $komentar->produk_id).'#komentar-'.$komentar->id)
            ->with('success', 'Balasan berhasil ditambahkan.');
    }
}
