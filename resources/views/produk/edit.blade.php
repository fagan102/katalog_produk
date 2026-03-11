@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <section class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5 p-4 rounded-4 bg-white shadow-sm border-start border-warning border-5">
                <div class="text-center text-md-start mb-3 mb-md-0">
                    <span class="text-warning fw-bold text-uppercase small tracking-widest">Update Information</span>
                    <h2 class="fw-bold text-dark m-0 mt-1">Edit: {{ $produk->nama }}</h2>
                    <p class="text-muted small m-0">Pastikan data yang diubah sudah sesuai dengan fisik barang.</p>
                </div>
                
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.show', $produk->id) }}" class="btn btn-light rounded-pill px-4 py-2 fw-semibold transition-all hover-shadow text-primary">
                        <i class="fa-solid fa-eye me-1"></i> Lihat Detail
                    </a>
                    <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold transition-all hover-shadow">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </section>

            <div class="card border-0 shadow-sm rounded-5 overflow-hidden bg-white">
                <div class="card-body p-4 p-md-5">
                    @include('produk.partials.form', [
                        'action' => route('produk.update', $produk->id),
                        'method' => 'PUT',
                        'title' => 'Form Edit Produk',
                        'subtitle' => 'Perubahan akan langsung diterapkan pada katalog produk.',
                        'buttonText' => 'Simpan Perubahan',
                        'produk' => $produk,
                    ])
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Background halus agar kartu putih terlihat menonjol */
    body { 
        background-color: #f7f9fc; 
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .tracking-widest { 
        letter-spacing: 0.2em; 
    }

    /* Aksen border tebal di samping kiri header untuk penanda mode 'Edit' */
    .border-warning {
        border-left-width: 6px !important;
    }

    /* Efek hover pada tombol */
    .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transform: translateY(-2px);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    /* Tombol Simpan (Primary) */
    .btn-warning {
        background-color: #f59e0b;
        border: none;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        color: white;
    }

    .btn-warning:hover {
        background-color: #d97706;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(245, 158, 11, 0.2);
        color: white;
    }

    /* Styling input agar senada dengan form tambah produk sebelumnya */
    .form-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }
</style>
@endsection