<div class="grid gap-8 xl:grid-cols-[minmax(0,1.5fr)_380px]">
    <section class="overflow-hidden rounded-sm border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-8 py-6">
            <h3 class="text-2xl font-bold text-slate-900">{{ $title }}</h3>
            <p class="mt-2 text-sm text-slate-500">{{ $subtitle }}</p>
        </div>

        <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-8 p-8">
            @csrf
            @if ($method !== 'POST')
                @method($method)
            @endif

            <div class="grid gap-6 md:grid-cols-2">
                <div class="md:col-span-2">
                    <label for="nama" class="mb-2 block text-sm font-semibold text-slate-700">Nama Produk</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $produk?->nama) }}" class="w-full rounded-sm border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="Contoh: Monitor Ultrawide 34 inci">
                    @error('nama')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga" class="mb-2 block text-sm font-semibold text-slate-700">Harga</label>
                    <input type="number" min="0" id="harga" name="harga" value="{{ old('harga', $produk?->harga) }}" class="w-full rounded-sm border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="150000">
                    @error('harga')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stok" class="mb-2 block text-sm font-semibold text-slate-700">Stok</label>
                    <input type="number" min="0" id="stok" name="stok" value="{{ old('stok', $produk?->stok) }}" class="w-full rounded-sm border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="20">
                    @error('stok')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi" class="mb-2 block text-sm font-semibold text-slate-700">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="7" class="w-full rounded-sm border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100" placeholder="Tuliskan ringkasan produk, spesifikasi, atau konteks penggunaannya.">{{ old('deskripsi', $produk?->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="foto" class="mb-2 block text-sm font-semibold text-slate-700">Foto Produk</label>
                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/jpg" class="block w-full rounded-sm border border-dashed border-slate-300 bg-slate-50 px-4 py-4 text-sm text-slate-500 file:mr-4 file:rounded-xl file:border-0 file:bg-slate-900 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-600">
                    @error('foto')
                        <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-6">
                <button type="submit" class="inline-flex items-center gap-2 rounded-sm bg-slate-950 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">
                    <i class="fa-solid fa-floppy-disk"></i>
                    {{ $buttonText }}
                </button>
                <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-2 rounded-sm border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-50">
                    <i class="fa-solid fa-xmark"></i>
                    Batal
                </a>
            </div>
        </form>
    </section>
</div>