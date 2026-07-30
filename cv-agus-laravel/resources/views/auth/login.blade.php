@extends('layouts.app')

@section('title', 'Login — Admin CV Agus Setiawan')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">
    <!-- Background Effect -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-amber-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative w-full max-w-md">
        <!-- Logo / Brand -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-amber-400 font-serif">CV Akademik</h1>
            <p class="text-slate-400 text-sm mt-1">Agus Setiawan, M.Kom.</p>
        </div>

        <!-- Login Card -->
        <div class="bento-card rounded-2xl p-8">
            <h2 class="text-xl font-semibold mb-6">Login Admin</h2>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-400 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-lg text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/30 transition-colors"
                        placeholder="admin@polsri.ac.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-4 py-2.5 bg-slate-800/50 border border-slate-700 rounded-lg text-slate-100 placeholder-slate-500 focus:outline-none focus:border-amber-500/50 focus:ring-1 focus:ring-amber-500/30 transition-colors"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-400">
                        <input type="checkbox" name="remember" class="rounded bg-slate-800 border-slate-600 text-amber-500 focus:ring-amber-500/30">
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold rounded-lg transition-all duration-200 hover:shadow-lg hover:shadow-amber-500/25">
                    Masuk
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                Hanya untuk admin. Kembali ke <a href="{{ route('home') }}" class="text-amber-400 hover:text-amber-300">beranda</a>.
            </p>
        </div>
    </div>
</div>

<style>
    .bento-card {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .bento-card:hover {
        border-color: rgba(245, 158, 11, 0.3);
        box-shadow: 0 10px 30px -10px rgba(245, 158, 11, 0.1);
    }
</style>
@endsection
