@extends('layout.app')

@section('content')
@php
    $isAdmin = auth()->user()?->level === 'admin';
@endphp

<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('produk.index') }}" class="btn btn-light rounded-pill px-4 shadow-sm border-0">
            <i class="fa-solid fa-arrow-left me-2 text-primary"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="row g-5">
        <div class="col-lg-6">
            <div class="product-image-card shadow-sm rounded-5 overflow-hidden position-sticky" style="top: 20px;">
                <div class="badge-stock-detail">{{ $produk->stok }} Unit Tersedia</div>
                <img src="{{ $produk->foto ? Storage::url($produk->foto) : 'https://via.placeholder.com/800x800' }}" 
                     alt="{{ $produk->nama }}" class="img-fluid w-100 object-cover" style="min-height: 500px;">
            </div>
        </div>

        <div class="col-lg-6">
            <div class="ps-lg-4">
                <span class="text-primary fw-bold text-uppercase small tracking-widest">Premium Product</span>
                <h1 class="display-5 fw-bold text-dark mt-2 mb-3">{{ $produk->nama }}</h1>
                
                <div class="d-flex align-items-center mb-4">
                    <h2 class="text-primary fw-bold m-0 me-3">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h2>
                    <span class="badge bg-soft-primary text-primary rounded-pill px-3">Original Price</span>
                </div>

                <div class="card border-0 bg-white shadow-sm rounded-4 p-4 mb-4">
                    <h6 class="fw-bold text-dark mb-3">Deskripsi Produk</h6>
                    <p class="text-muted leading-relaxed mb-0">
                        {{ $produk->deskripsi ?: 'Produk ini belum memiliki deskripsi detail.' }}
                    </p>
                </div>

                <div class="row g-3 mb-5">
                    <div class="col-6">
                        <div class="info-box p-3 rounded-4 bg-light border-0 text-center">
                            <small class="text-muted d-block mb-1 text-uppercase">Stok</small>
                            <span class="fw-bold fs-5">{{ $produk->stok }} Unit</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="info-box p-3 rounded-4 bg-light border-0 text-center">
                            <small class="text-muted d-block mb-1 text-uppercase">Terdaftar</small>
                            <span class="fw-bold fs-5">{{ $produk->created_at?->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                @if ($isAdmin)
                <div class="d-flex gap-3 mb-5">
                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning flex-grow-1 py-3 fw-bold rounded-4 text-white">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Edit Data
                    </a>
                    <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="flex-grow-1" onsubmit="return confirm('Hapus produk?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100 py-3 fw-bold rounded-4">
                            <i class="fa-solid fa-trash-can me-2"></i> Hapus
                        </button>
                    </form>
                </div>
                @endif

                <hr class="my-5 opacity-25">

                <div class="comment-section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold m-0">Komentar ({{ $komentars->count() }})</h4>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
                        <form action="{{ route('produk.komentar.store', $produk->id) }}" method="POST">
                            @csrf
                            <textarea name="komentar" rows="3" class="form-control border-0 bg-light rounded-4 p-3 mb-3 shadow-none" 
                                      placeholder="Apa pendapatmu tentang produk ini?">{{ old('komentar') }}</textarea>
                            <button type="submit" class="btn btn-primary px-4 py-2 rounded-pill fw-bold">
                                <i class="fa-solid fa-paper-plane me-2"></i> Kirim
                            </button>
                        </form>
                    </div>

                    <div class="comment-list">
                        @forelse ($komentars as $komentar)
                        <div class="comment-item mb-4 pb-4 border-bottom">
                            <div class="d-flex justify-content-between">
                                <h6 class="fw-bold text-dark mb-1">{{ $komentar->user->nama ?? 'User' }}</h6>
                                <small class="text-muted" style="font-size: 11px;">{{ $komentar->created_at?->diffForHumans() }}</small>
                            </div>
                            <p class="text-muted small mb-3">{{ $komentar->komentar }}</p>

                            @foreach ($komentar->balasan as $balasan)
                            <div class="ms-4 p-3 bg-light rounded-4 mb-2" style="border-left: 3px solid #007bff;">
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-bold small text-dark">Admin Replied</span>
                                    <small class="text-muted" style="font-size: 10px;">{{ $balasan->created_at?->format('d/m/Y') }}</small>
                                </div>
                                <p class="small text-secondary mb-0">{{ $balasan->balasan }}</p>
                            </div>
                            @endforeach
                        </div>
                        @empty
                        <p class="text-center text-muted small py-4 italic">Belum ada komentar.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body { background-color: #fbfbfb; font-family: 'Plus Jakarta Sans', sans-serif; }
    .tracking-widest { letter-spacing: 0.15em; }
    .bg-soft-primary { background: #e7f1ff; color: #0d6efd; }
    .leading-relaxed { line-height: 1.8; }
    
    .product-image-card { 
        position: relative; 
        background: #fff;
        border: 1px solid #f0f0f0;
    }
    
    .badge-stock-detail {
        position: absolute; top: 20px; right: 20px;
        background: rgba(0,0,0,0.7);
        color: #fff; padding: 6px 18px; border-radius: 50px;
        font-size: 12px; font-weight: bold; z-index: 2;
        backdrop-filter: blur(5px);
    }

    .info-box { transition: all 0.3s ease; border: 1px solid transparent; }
    .info-box:hover { background: #fff !important; border-color: #0d6efd; transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

    .btn-warning { background-color: #ffc107; border: none; }
    .btn-warning:hover { background-color: #ffb300; }
    
    textarea:focus { background-color: #fff !important; border: 1px solid #0d6efd !important; }
</style>
@endsection