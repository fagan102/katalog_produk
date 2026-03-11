@extends('layout.app')

@section('content')
@php
    $isAdmin = auth()->user()?->level === 'admin';
@endphp

<div class="container py-5">
    <section class="mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <form action="{{ route('produk.index') }}" method="GET" class="search-wrapper shadow-sm">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-white ps-4">
                            <i class="fa-solid fa-magnifying-glass text-muted"></i>
                        </span>
                        <input type="search" name="search" value="{{ $search }}" 
                               class="form-control border-0 py-3 ps-2 shadow-none" 
                               placeholder="Cari produk impianmu...">
                    </div>
                </form>
                @if ($search)
                    <div class="text-center mt-3">
                        <a href="{{ route('produk.index') }}" class="text-muted small text-decoration-none">
                            <i class="fa-solid fa-rotate-left me-1"></i> Reset Pencarian
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0" style="letter-spacing: 1px;">
            {{ $isAdmin ? 'MANAGE INVENTORY' : 'OUR COLLECTIONS' }}
        </h3>
        @if($isAdmin)
            <a href="{{ route('produk.create') }}" class="btn btn-dark btn-sm rounded-pill px-3">
                <i class="fa-solid fa-plus me-1"></i> Produk Baru
            </a>
        @endif
    </div>

    @if ($isAdmin)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold text-muted">Info Produk</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Harga</th>
                            <th class="py-3 text-uppercase small fw-bold text-muted">Stok</th>
                            <th class="py-3 text-center text-uppercase small fw-bold text-muted">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $produk)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $produk->foto ? Storage::url($produk->foto) : 'https://via.placeholder.com/100' }}" 
                                         class="rounded-3 me-3 object-cover" style="width: 50px; height: 50px;">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $produk->nama }}</div>
                                        <div class="text-muted small">{{ $produk->komentar_count }} Komentar</div>
                                    </div>
                                </div>
                            </td>
                            <td class="fw-bold text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $produk->stok > 0 ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }} rounded-pill px-3">
                                    {{ $produk->stok }} Unit
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group shadow-sm rounded-3">
                                    <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-white btn-sm text-primary"><i class="fa-solid fa-eye"></i></a>
                                    <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-white btn-sm text-warning"><i class="fa-solid fa-pen"></i></a>
                                    <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-white btn-sm text-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted">Belum ada data produk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @else
        <div class="row g-4">
            @forelse ($produks as $produk)
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('produk.show', $produk->id) }}" class="card-product text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="position-relative">
                            <img src="{{ $produk->foto ? Storage::url($produk->foto) : 'https://via.placeholder.com/400x300' }}" 
                                 class="card-img-top object-cover" style="height: 220px;">
                            <div class="badge-stock">{{ $produk->stok }} Unit Ready</div>
                        </div>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-dark mb-2">{{ $produk->nama }}</h5>
                            <p class="text-muted small mb-3 line-clamp-2">{{ $produk->deskripsi }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                <span class="fs-5 fw-bold text-primary">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                <span class="small text-muted"><i class="fa-regular fa-comment me-1"></i> {{ $produk->komentar_count }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" style="width: 80px; opacity: 0.3;">
                <p class="mt-3 text-muted">Produk tidak ditemukan.</p>
            </div>
            @endforelse
        </div>
    @endif
</div>

<style>
    /* Global Look */
    body { background-color: #f8f9fa; font-family: 'Plus Jakarta Sans', sans-serif; }
    .object-cover { object-fit: cover; }

    /* Search Wrapper */
    .search-wrapper {
        background: #fff;
        border-radius: 50px;
        overflow: hidden;
        border: 1px solid #eee;
    }
    
    /* Product Card User */
    .card-product { transition: all 0.3s ease; display: block; }
    .card-product:hover { transform: translateY(-10px); }
    .badge-stock {
        position: absolute; top: 15px; left: 15px;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(5px);
        padding: 5px 15px; border-radius: 50px;
        font-size: 11px; font-weight: bold; color: #333;
    }

    /* Admin Table Styling */
    .bg-soft-success { background: #e8f5e9; color: #2e7d32; }
    .bg-soft-danger { background: #ffebee; color: #c62828; }
    .btn-white { background: #fff; border: 1px solid #eee; }
    .btn-white:hover { background: #f8f9fa; }

    /* Truncate text 2 baris */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>
@endsection