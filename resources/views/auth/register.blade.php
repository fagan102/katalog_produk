<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Inventaris Pro</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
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

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .input-focus:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px -8px rgba(59, 130, 246, 0.4);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4 py-12">

    <div class="w-full max-w-2xl glass-card rounded-[2.5rem] shadow-2xl overflow-hidden p-8 md:p-12 transition-all duration-500">
        
        <div class="text-center mb-10">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 text-white rounded-2xl rotate-3 mb-4 shadow-lg shadow-blue-500/40">
                <i class="fa-solid fa-user-plus text-2xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mulai Perjalanan Anda</h2>
            <p class="text-slate-500 mt-2 font-medium">Buat akun untuk manajemen inventaris yang lebih cerdas.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">
            @csrf

            @if ($errors->any())
                <div class="md:col-span-2 rounded-2xl bg-red-50 border border-red-100 p-4 mb-2 text-center text-sm text-red-600 font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="md:col-span-2 space-y-2 input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-signature"></i>
                    </span>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="John Doe">
                </div>
            </div>

            <div class="space-y-2 input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-at"></i>
                    </span>
                    <input type="text" name="username" value="{{ old('username') }}" required
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="john123">
                </div>
            </div>

            <div class="space-y-2 input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Email</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-envelope"></i>
                    </span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="john@example.com">
                </div>
            </div>

            <div class="space-y-2 input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-lock text-sm"></i>
                    </span>
                    <input type="password" name="password" required
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="space-y-2 input-focus transition-all duration-300">
                <label class="block text-sm font-bold text-slate-700 ml-1">Ulangi Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                        <i class="fa-solid fa-shield-check text-sm"></i>
                    </span>
                    <input type="password" name="password_confirmation" required
                        class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 rounded-2xl ring-1 ring-slate-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        placeholder="••••••••">
                </div>
            </div>

            <div class="md:col-span-2 pt-6">
                <button type="submit" 
                    class="w-full bg-slate-900 hover:bg-blue-600 text-white font-bold py-4 rounded-2xl transition-all duration-300 shadow-xl shadow-slate-900/20 active:scale-95 flex items-center justify-center gap-3 group">
                    Daftar Sekarang
                    <i class="fa-solid fa-rocket text-sm group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>
        </form>

        <div class="mt-10 pt-8 border-t border-slate-100 text-center">
            <p class="text-slate-500 font-medium">
                Sudah punya akun? 
                <a href="/login" class="text-blue-600 font-bold hover:text-blue-700 transition-colors">Masuk di sini</a>
            </p>
        </div>
    </div>

</body>
</html>