<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Sinergi - Landing Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-white text-slate-900">

    <nav class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-50 border-b border-slate-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center group">
                <div class="relative flex items-center justify-center w-10 h-10 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl shadow-lg group-hover:rotate-12 transition-transform duration-300">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <div class="ml-3 flex flex-col">
                    <span class="text-xl font-black tracking-tighter text-slate-900 leading-none">TECH<span class="text-blue-600">NOVA</span></span>
                    <span class="text-[10px] font-bold text-slate-400 tracking-[0.2em] uppercase leading-tight">Sinergi</span>
                </div>
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-bold {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-600' }}">HOME</a>
                <a href="{{ route('karyawan') }}" class="text-sm font-bold {{ request()->routeIs('karyawan') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-600' }}">KARYAWAN</a>
                <a href="{{ route('proyek') }}" class="text-sm font-bold {{ request()->routeIs('proyek') ? 'text-blue-600' : 'text-slate-500 hover:text-blue-600' }}">PROYEK</a>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-slate-50 border-t mt-20 py-12 text-center">
        <p class="text-sm font-bold text-slate-900 uppercase tracking-widest">PT. TechNova Sinergi Indonesia</p>
        <p class="text-xs text-slate-400 mt-2"></p>
    </footer>
</body>
</html>