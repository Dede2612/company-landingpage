@extends('layouts.app')

@section('content')
<div class="bg-white text-slate-900 font-sans">
    
    <section class="relative pt-20 pb-32 overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[600px] h-[600px] bg-gradient-to-br from-blue-600/20 to-purple-600/20 rounded-full blur-3xl"></div>
        
        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col items-center text-center">
                <div class="inline-flex items-center space-x-2 bg-blue-50 border border-blue-100 rounded-full px-4 py-1 mb-8 shadow-sm">
                    <span class="flex h-2 w-2 rounded-full bg-blue-600 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-700">Digital Innovation Hub</span>
                </div>
                
                <h1 class="text-6xl md:text-8xl font-black mb-8 leading-tight tracking-tighter">
                    Masa Depan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600">Teknologi Terpadu.</span>
                </h1>
                
                <p class="max-w-2xl text-slate-500 text-lg md:text-xl mb-12 leading-relaxed">
                    PT. TechNova Sinergi Indonesia hadir untuk mendobrak batas digital. Kami menyinergikan data, divisi, dan talenta terbaik untuk hasil proyek yang luar biasa.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('proyek') }}" class="px-10 py-4 bg-slate-900 text-white font-bold rounded-2xl shadow-2xl hover:bg-blue-600 transition-all duration-300 transform hover:scale-105">
                        Lihat Portofolio
                    </a>
                    <a href="{{ route('karyawan') }}" class="px-10 py-4 bg-white text-slate-900 font-bold rounded-2xl border-2 border-slate-100 hover:border-blue-600 transition-all duration-300">
                        Tim Ahli Kami
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 -mt-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white/70 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] border border-white flex flex-col items-center text-center group hover:bg-blue-600 transition-all duration-500">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                        <svg class="w-8 h-8 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-slate-400 group-hover:text-blue-100 font-bold uppercase tracking-widest text-xs mb-2">Talenta Terbaik</h3>
                    <p class="text-5xl font-black text-slate-900 group-hover:text-white tracking-tighter">{{ $stats['total_karyawan'] }}</p>
                </div>

                <div class="bg-white/70 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] border border-white flex flex-col items-center text-center group hover:bg-indigo-600 transition-all duration-500">
                    <div class="w-16 h-16 bg-indigo-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                        <svg class="w-8 h-8 text-indigo-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="text-slate-400 group-hover:text-indigo-100 font-bold uppercase tracking-widest text-xs mb-2">Divisi Strategis</h3>
                    <p class="text-5xl font-black text-slate-900 group-hover:text-white tracking-tighter">{{ $stats['total_divisi'] }}</p>
                </div>

                <div class="bg-white/70 backdrop-blur-xl p-10 rounded-[2.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.07)] border border-white flex flex-col items-center text-center group hover:bg-purple-600 transition-all duration-500">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-white/20 transition-colors">
                        <svg class="w-8 h-8 text-purple-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <h3 class="text-slate-400 group-hover:text-purple-100 font-bold uppercase tracking-widest text-xs mb-2">Proyek Aktif</h3>
                    <p class="text-5xl font-black text-slate-900 group-hover:text-white tracking-tighter">{{ $stats['total_proyek'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-32">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-24 items-center">
                <div class="relative">
                    <div class="absolute -top-10 -left-10 w-32 h-32 bg-yellow-400 rounded-full mix-blend-multiply opacity-20 animate-bounce"></div>
                    <h2 class="text-4xl font-black mb-8 leading-tight">Membangun Ekosistem Digital <br> Bersama <span class="text-blue-600">Para Ahli.</span></h2>
                    <p class="text-slate-500 text-lg mb-10 leading-relaxed">
                        Visi kami bukan sekadar menjadi yang terbaik, tapi menjadi yang paling berdampak. Kami percaya setiap baris kode dan setiap strategi divisi berkontribusi pada kemajuan industri.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="p-6 bg-slate-50 rounded-3xl">
                            <h4 class="font-bold text-slate-900 mb-2">Visi</h4>
                            <p class="text-sm text-slate-500">Inovasi tanpa henti untuk masa depan digital Indonesia.</p>
                        </div>
                        <div class="p-6 bg-slate-50 rounded-3xl">
                            <h4 class="font-bold text-slate-900 mb-2">Misi</h4>
                            <p class="text-sm text-slate-500">Integritas data dan kolaborasi antar divisi yang solid.</p>
                        </div>
                    </div>
                </div>
                
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" class="rounded-[3rem] shadow-2xl rotate-3 hover:rotate-0 transition-transform duration-700" alt="Teamwork">
                </div>
            </div>
        </div>
    </section>
</div>
@endsection