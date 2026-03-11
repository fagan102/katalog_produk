<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Inventaris Pro</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Background Animasi Berjalan */
        body {
            background: linear-gradient(-45deg, #0f172a, #1e3a8a, #3b82f6, #020617);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Efek Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .input-focus:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-[440px] glass-card rounded-[2.5rem] shadow-2xl overflow-hidden p-10 transition-all duration-500">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-tr from-blue-600 to-indigo-400 text-white rounded-3xl rotate-12 mb-6 shadow-xl shadow-blue-500/30">
                <i class="fa-solid fa-bolt-lightning text-3xl -rotate-12"></i>
            </div>
            <h2 class="text-4xl font-extrabold text-slate-900 tracking-tight">Halo Lagi!</h2>
            <p class="text-slate-500 mt-3 font-medium">Kelola inventaris Anda dengan gaya.</p>
        </div>

        <form action="{{ route('login.store') }}" method="POST" class="space-y-5">
            @csrf

            @if (session('status') || $errors->any())
                <div class="animate-pulse rounded-2xl bg-red-50 border border-red-100 p-4 mb-4">
                    <p class="text-sm text-red-600 font-semibold text-center">
                        {{ session('status') ?? $errors->first() }}
                    </p>
                </div>
            @endif

            <div class="space-y-2 group input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-at"></i>
                    </span>
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all placeholder:text-slate-400"
                        placeholder="username_anda">
                </div>
            </div>

            <div class="space-y-2 group input-focus transition-all duration-300">
                <div class="flex justify-between items-center ml-1">
                    <label class="block text-sm font-bold text-slate-700">Password</label>
                    <a href="#" class="text-xs font-bold text-blue-600 hover:text-blue-700">Lupa?</a>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-fingerprint"></i>
                    </span>
                    <input type="password" name="password" required
                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all placeholder:text-slate-400"
                        placeholder="••••••••">
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-slate-900 hover:bg-blue-600 text-white font-bold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-slate-900/20 active:scale-95 flex items-center justify-center gap-2 group">
                Masuk ke Dasbor
                <i class="fa-solid fa-arrow-right text-sm group-hover:translate-x-1 transition-transform"></i>
            </button>
        </form>

        <div class="mt-10 pt-8 border-t border-slate-100 text-center">
            <p class="text-slate-500 font-medium">
                Baru di sini? 
                <a href="/register" class="text-blue-600 font-bold hover:text-blue-700 transition-colors">Buat Akun</a>
            </p>
        </div>
    </div>

</body>
</html>