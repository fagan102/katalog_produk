<?php

namespace Tests\Feature;

use App\Models\BalasKomentarProduk;
use App\Models\KomentarProduk;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukInteractionTest extends TestCase
{
    use RefreshDatabase;

    public function test_produk_index_supports_search_for_authenticated_users(): void
    {
        $user = User::factory()->create();

        Produk::create([
            'nama' => 'Keyboard Mekanik',
            'deskripsi' => 'Keyboard gaming dengan switch tactile.',
            'harga' => 850000,
            'stok' => 10,
        ]);

        Produk::create([
            'nama' => 'Mouse Ergonomis',
            'deskripsi' => 'Mouse kantor untuk penggunaan harian.',
            'harga' => 250000,
            'stok' => 7,
        ]);

        $response = $this->actingAs($user)->get(route('produk.index', ['search' => 'keyboard']));

        $response->assertOk();
        $response->assertSee('Keyboard Mekanik');
        $response->assertDontSee('Mouse Ergonomis');
    }

    public function test_authenticated_users_can_comment_and_reply_on_produk(): void
    {
        $pengguna = User::factory()->create();
        $admin = User::factory()->create(['level' => 'admin']);

        $produk = Produk::create([
            'nama' => 'Monitor 4K',
            'deskripsi' => 'Monitor resolusi tinggi untuk desain.',
            'harga' => 3250000,
            'stok' => 4,
        ]);

        $this->actingAs($pengguna)
            ->post(route('produk.komentar.store', $produk), [
                'komentar' => 'Apakah produk ini mendukung HDR?',
            ])
            ->assertRedirect(route('produk.show', $produk).'#komentar-panel');

        $komentar = KomentarProduk::first();

        $this->assertNotNull($komentar);
        $this->assertSame('Apakah produk ini mendukung HDR?', $komentar->komentar);

        $this->actingAs($admin)
            ->post(route('komentar.balasan.store', $komentar), [
                'balasan' => 'Ya, monitor ini mendukung HDR10.',
            ])
            ->assertRedirect(route('produk.show', $produk).'#komentar-'.$komentar->id);

        $this->assertDatabaseHas((new KomentarProduk())->getTable(), [
            'produk_id' => $produk->id,
            'user_id' => $pengguna->id,
            'komentar' => 'Apakah produk ini mendukung HDR?',
        ]);

        $this->assertDatabaseHas((new BalasKomentarProduk())->getTable(), [
            'komentar_id' => $komentar->id,
            'user_id' => $admin->id,
            'balasan' => 'Ya, monitor ini mendukung HDR10.',
        ]);
    }
}