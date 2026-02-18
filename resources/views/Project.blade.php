@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen">
    <section class="pt-20 pb-12 bg-slate-50">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-5xl font-black text-slate-900 mb-4 tracking-tighter">
                Portofolio <span class="text-blue-600">Proyek.</span>
            </h1>
            <p class="text-slate-500 max-w-2xl mx-auto text-lg">
                Daftar inisiatif strategis dan solusi digital yang telah dan sedang kami kerjakan untuk mitra terbaik kami.
            </p>
        </div>
    </section>

    <section class="py-20">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($projects as $project)
                <div class="group relative bg-white rounded-[2.5rem] border border-slate-100 shadow-[0_10px_40px_rgba(0,0,0,0.03)] overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all duration-500">
                    
                    <div class="absolute top-0 right-0 p-8 opacity-[0.03] group-hover:opacity-[0.08] transition-opacity">
                        <svg class="w-32 h-32 text-slate-900" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"></path>
                        </svg>
                    </div>

                    <div class="p-10 relative z-10">
                        <div class="mb-6">
                            <span class="inline-flex items-center px-4 py-1 rounded-full text-xs font-black uppercase tracking-widest {{ $project['status'] == 'ongoing' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $project['status'] == 'ongoing' ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' }}"></span>
                                {{ $project['status'] }}
                            </span>
                        </div>

                        <h4 class="text-2xl font-black text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">
                            {{ $project['name'] }}
                        </h4>

                        <div class="flex items-center text-slate-400 mb-6">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            <span class="text-sm font-bold uppercase tracking-wider">Klien: {{ $project['client'] }}</span>
                        </div>

                        <p class="text-slate-500 leading-relaxed mb-8">
                            {{ Str::limit($project['description'], 120) }}
                        </p>

                        <div class="pt-8 border-t border-slate-50 flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-[10px] font-bold">
                                    {{ strtoupper(substr($project['pic']['name'] ?? 'NA', 0, 2)) }}
                                </div>
                                <div class="ml-3">
                                    <p class="text-[10px] text-slate-400 uppercase font-bold tracking-tighter">Manajer Proyek</p>
                                    <p class="text-xs font-bold text-slate-700">{{ $project['pic']['name'] ?? 'Tidak Ada PIC' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] text-slate-400 uppercase font-bold tracking-tighter">Mulai</p>
                                <p class="text-xs font-bold text-slate-700">{{ \Carbon\Carbon::parse($project['start_date'])->format('M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if(count($projects) == 0)
            <div class="text-center py-40">
                <div class="inline-flex p-6 rounded-full bg-slate-50 mb-4">
                    <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Belum ada proyek tersedia</h3>
                <p class="text-slate-500">Cek kembali nanti untuk pembaruan data.</p>
            </div>
            @endif
        </div>
    </section>
</div>
@endsection