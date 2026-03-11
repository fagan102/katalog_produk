<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KATALOG - Dashboard</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar-gradient {
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        }
        .nav-link-active {
            background: rgba(59, 130, 246, 0.1);
            color: #60a5fa !important;
            border-right: 4px solid #3b82f6;
        }
        .content-canvas {
            border-radius: 2rem 0 0 2rem;
            box-shadow: -20px 0 40px rgba(0,0,0,0.02);
        }
        @media (max-width: 1024px) {
            .content-canvas { border-radius: 0; }
        }
    </style>
</head>
<body class="h-screen overflow-hidden text-slate-900">
    @php
        $isAdmin = auth()->user()?->level === 'admin';
    @endphp

    <div class="flex h-full">
        <aside class="sidebar-gradient flex h-screen w-20 lg:w-72 shrink-0 flex-col text-white transition-all duration-300">
            <div class="flex items-center gap-3 px-6 py-8">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 shadow-lg shadow-blue-500/30">
                    <i class="fa-solid fa-cube text-lg"></i>
                </div>
                <span class="hidden text-xl font-bold tracking-tight lg:block">KATALOG PRODUK<span class="text-blue-500">.</span></span>
            </div>

            <div class="mx-4 mb-8 hidden rounded-2xl bg-white/5 p-4 lg:block">
                <p class="text-[10px] uppercase tracking-[0.2em] text-slate-500">Logged in as</p>
                <p class="truncate font-semibold text-slate-200">{{ auth()->user()?->nama ?? 'Administrator' }}</p>
                <div class="mt-2 flex items-center gap-2">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                    <span class="text-[10px] text-slate-400">Online Mode</span>
                </div>
            </div>

            <nav class="flex-grow space-y-1 px-3">
                <p class="mb-4 hidden px-4 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500 lg:block">Menu Utama</p>
                
                <a href="{{ route('produk.index') }}" 
                   class="group flex items-center justify-center rounded-xl py-3 text-slate-400 transition-all hover:bg-white/5 hover:text-white lg:justify-start lg:px-4 {{ request()->routeIs('produk.index') ? 'nav-link-active' : '' }}">
                    <i class="fa-solid fa-grid-2 text-lg lg:w-6 lg:text-base"></i>
                    <span class="ml-3 hidden font-medium lg:block">Katalog Produk</span>
                </a>

                @if ($isAdmin)
                <a href="{{ route('produk.create') }}" 
                   class="group flex items-center justify-center rounded-xl py-3 text-slate-400 transition-all hover:bg-white/5 hover:text-white lg:justify-start lg:px-4 {{ request()->routeIs('produk.create') ? 'nav-link-active' : '' }}">
                    <i class="fa-solid fa-circle-plus text-lg lg:w-6 lg:text-base"></i>
                    <span class="ml-3 hidden font-medium lg:block">Tambah Stok</span>
                </a>
                @endif

                <div class="my-6 border-t border-white/5"></div>

                <p class="mb-4 hidden px-4 text-[11px] font-bold uppercase tracking-[0.2em] text-slate-500 lg:block">Akun</p>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="group flex w-full items-center justify-center rounded-xl py-3 text-rose-400 transition-all hover:bg-rose-500/10 lg:justify-start lg:px-4">
                        <i class="fa-solid fa-power-off text-lg lg:w-6 lg:text-base"></i>
                        <span class="ml-3 hidden font-medium lg:block">Keluar Sesi</span>
                    </button>
                </form>
            </nav>

            <div class="p-6">
                <div class="hidden rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 p-4 shadow-lg lg:block">
                    <p class="text-xs font-medium text-blue-100"></p>
                    <p class="mt-1 text-[10px] text-blue-200"></p>
                </div>
            </div>
        </aside>

        <main class="content-canvas relative flex-1 overflow-y-auto bg-white transition-all duration-500">
            <header class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-100 bg-white/80 px-8 py-4 backdrop-blur-md">
                <div>
                    <h2 class="text-sm font-bold text-slate-400">Pusat Kendali</h2>
                    <p class="text-lg font-bold text-slate-800">Ringkasan Data</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <button class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-500 hover:bg-slate-200">
                        <i class="fa-solid fa-bell"></i>
                    </button>
                    <div class="h-10 w-10 overflow-hidden rounded-full border-2 border-blue-500 p-0.5">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()?->nama }}&background=0D8ABC&color=fff" class="h-full w-full rounded-full object-cover">
                    </div>
                </div>
            </header>

            <div class="p-8">
                @if (session('success'))
                <div class="mb-8 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50 px-6 py-4 text-emerald-700 shadow-sm animate-in fade-in slide-in-from-top-4 duration-500">
                    <i class="fa-solid fa-circle-check text-xl"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                @endif

                <div class="min-h-[calc(100vh-200px)]">
                    @yield('content')
                </div>

                <footer class="mt-12 border-t border-slate-100 py-6 text-center text-sm text-slate-400">
                    &copy; <span class="font-bold text-slate-600">HELBOYY</span>
                </footer>
            </div>
        </main>
    </div>

</body>
</html>