@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <section class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 p-4 rounded-4 bg-white shadow-sm border border-light">
                <div class="text-center text-md-start mb-3 mb-md-0">
                    <span class="text-primary fw-bold text-uppercase small tracking-widest">Inventory Management</span>
                    <h2 class="fw-bold text-dark m-0 mt-1">Tambah Produk Baru</h2>
                    <p class="text-muted small m-0">Lengkapi detail produk untuk dipublikasikan ke katalog.</p>
                </div>
                
                <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold transition-all hover-shadow">
                    <i class="fa-solid fa-arrow-left me-2"></i> Batal & Kembali
                </a>
            </section>

            <div class="card border-0 shadow-sm rounded-5 overflow-hidden bg-white p-2">
                <div class="card-body p-4 p-md-5">
                    @include('produk.partials.form', [
                        'action' => route('produk.store'),
                        'method' => 'POST',
                        'title' => 'Rincian Produk',
                        'subtitle' => 'Informasi ini akan muncul di halaman depan toko Anda.',
                        'buttonText' => 'Publikasikan Produk',
                        'produk' => null,
                    ])
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Mengubah nuansa latar belakang body agar komponen putih terlihat 'pop-out' */
    body { 
        background-color: #f4f7fa; 
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .tracking-widest { 
        letter-spacing: 0.2em; 
    }

    /* Efek hover pada tombol kembali */
    .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transform: translateY(-2px);
    }

    /* Transisi Halus */
    .transition-all {
        transition: all 0.3s ease;
    }

    /* Mempercantik input di dalam form partials jika menggunakan class standar bootstrap */
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        background-color: #fff;
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Tombol Simpan Produk */
    .btn-primary {
        background-color: #0f172a; /* Hitam pekat agar terlihat elegan */
        border: none;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background-color: #1e293b;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.2);
    }
</style>
@endsection