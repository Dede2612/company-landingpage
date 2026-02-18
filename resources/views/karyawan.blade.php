@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen">
    <section class="pt-20 pb-12 bg-slate-50">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end gap-4">
                <div class="text-left">
                    <h1 class="text-5xl font-black text-slate-900 mb-4 tracking-tighter">
                        Direktori <span class="text-blue-600">Talenta.</span>
                    </h1>
                    <p class="text-slate-500 max-w-xl text-lg">
                        Daftar profesional berbakat yang menggerakkan inovasi di setiap divisi PT. TechNova Sinergi Indonesia.
                    </p>
                </div>
                <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-slate-100">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Personel</p>
                    <p class="text-2xl font-black text-blue-600 leading-none">{{ count($employees) }} Karyawan</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-6">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-[0_20px_50px_rgba(0,0,0,0.04)] overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-slate-400">Nama Lengkap</th>
                            <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-slate-400">Jabatan</th>
                            <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-slate-400">Departemen</th>
                            <th class="px-8 py-6 text-xs font-black uppercase tracking-[0.2em] text-slate-400 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($employees as $emp)
                        <tr class="group hover:bg-blue-50/30 transition-colors">
                            <td class="px-8 py-6">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-slate-200 to-slate-100 flex items-center justify-center text-slate-500 font-bold text-xs mr-4 border border-white shadow-sm group-hover:from-blue-600 group-hover:to-blue-400 group-hover:text-white transition-all duration-300">
                                        {{ strtoupper(substr($emp['name'], 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-slate-700 group-hover:text-blue-600 transition-colors">{{ $emp['name'] }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-slate-500 font-medium">
                                {{ $emp['position'] }}
                            </td>
                            <td class="px-8 py-6">
                                <span class="px-4 py-1.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold uppercase tracking-wider">
                                    {{ $emp['department']['name'] }}
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="inline-flex items-center px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest {{ $emp['status'] == 'aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $emp['status'] == 'aktif' ? 'bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]' : 'bg-rose-500' }}"></span>
                                    {{ $emp['status'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                @if(count($employees) == 0)
                <div class="py-20 text-center">
                    <p class="text-slate-400 font-medium italic">Data karyawan tidak ditemukan dalam sistem.</p>
                </div>
                @endif
            </div>
            
            <p class="mt-8 text-center text-slate-400 text-xs tracking-widest uppercase font-medium">
                PT. TechNova Sinergi Indonesia •
            </p>
        </div>
    </section>
</div>
@endsection