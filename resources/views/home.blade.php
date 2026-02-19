@extends('layouts.app')

@section('content')
<div>

    <!-- ══════════════════════════════════════
         HERO SECTION
    ══════════════════════════════════════ -->
    <section class="relative min-h-[92vh] flex items-center overflow-hidden" style="background: #f7f6f2;">
        <!-- Background accent blobs -->
        <div class="blob" style="width:700px;height:700px;background:rgba(59,91,219,0.07);top:-200px;right:-150px;"></div>
        <div class="blob" style="width:400px;height:400px;background:rgba(240,62,62,0.06);bottom:-100px;left:-100px;"></div>

        <!-- Geometric grid lines -->
        <div style="position:absolute;inset:0;background-image:linear-gradient(rgba(10,10,15,0.04) 1px, transparent 1px),linear-gradient(90deg, rgba(10,10,15,0.04) 1px, transparent 1px);background-size:80px 80px;pointer-events:none;"></div>

        <div class="max-w-7xl mx-auto px-6 md:px-10 py-24 w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Left: Text -->
                <div class="lg:col-span-7">
                    <div class="badge mb-8 reveal">
                        <span class="badge-dot"></span>
                        Digital Innovation Hub — Est. 2024
                    </div>

                    <h1 class="reveal" style="font-family:'Syne',sans-serif;font-size:clamp(52px, 8vw, 96px);font-weight:800;letter-spacing:-0.04em;line-height:0.95;margin-bottom:28px;transition-delay:0.1s;">
                        Masa<br>
                        Depan<br>
                        <span class="gradient-text">Teknologi.</span>
                    </h1>

                    <p class="reveal" style="font-size:18px;line-height:1.75;color:#5a5a6e;max-width:480px;margin-bottom:40px;transition-delay:0.2s;">
                        PT. TechNova Sinergi Indonesia mendobrak batas digital — menyinergikan <strong style="color:#0a0a0f;font-weight:500;">data</strong>, <strong style="color:#0a0a0f;font-weight:500;">divisi</strong>, dan <strong style="color:#0a0a0f;font-weight:500;">talenta terbaik</strong> untuk hasil yang luar biasa.
                    </p>

                    <div class="flex flex-wrap gap-4 reveal" style="transition-delay:0.3s;">
                        <a href="{{ route('proyek') }}" class="btn-primary">
                            <span>Lihat Portofolio →</span>
                        </a>
                        <a href="{{ route('karyawan') }}" class="btn-ghost">Tim Ahli Kami</a>
                    </div>

                    <!-- Trust bar -->
                    <div class="reveal mt-14" style="transition-delay:0.4s;">
                        <div style="font-size:11px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#9999aa;margin-bottom:12px;">Dipercaya oleh industri terkemuka</div>
                        <div class="flex flex-wrap gap-8 items-center">
                            @foreach(['Fintech Corp', 'EduTech ID', 'HealthSync', 'GovDigital'] as $brand)
                            <span style="font-family:'Syne',sans-serif;font-weight:700;font-size:13px;color:rgba(10,10,15,0.25);letter-spacing:0.05em;text-transform:uppercase;">{{ $brand }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Right: Stats Visual -->
                <div class="lg:col-span-5 relative reveal" style="transition-delay:0.2s;">
                    <!-- Floating card cluster -->
                    <div style="position:relative;z-index:1;">
                        <!-- Main large stat -->
                        <div style="background:var(--ink);border-radius:32px;padding:40px;color:white;margin-bottom:16px;position:relative;overflow:hidden;">
                            <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;border-radius:50%;background:rgba(59,91,219,0.25);filter:blur(40px);"></div>
                            <div style="font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:rgba(255,255,255,0.4);margin-bottom:8px;">Total Talenta Aktif</div>
                            <div style="font-family:'Syne',sans-serif;font-size:80px;font-weight:800;letter-spacing:-0.04em;line-height:1;color:white;">{{ $stats['total_karyawan'] }}</div>
                            <div style="font-size:13px;color:rgba(255,255,255,0.4);margin-top:8px;">Profesional berdedikasi</div>
                            <!-- Trend badge -->
                            <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(59,91,219,0.25);border-radius:100px;padding:6px 14px;margin-top:16px;">
                                <span style="color:#4c6ef5;font-size:12px;font-weight:700;">↑ 24%</span>
                                <span style="font-size:11px;color:rgba(255,255,255,0.4);">vs tahun lalu</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <!-- Divisi -->
                            <div style="background:white;border:1px solid rgba(10,10,15,0.07);border-radius:24px;padding:28px;">
                                <div style="font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#9999aa;margin-bottom:6px;">Divisi</div>
                                <div style="font-family:'Syne',sans-serif;font-size:52px;font-weight:800;letter-spacing:-0.04em;line-height:1;color:var(--ink);">{{ $stats['total_divisi'] }}</div>
                                <div style="font-size:12px;color:#9999aa;margin-top:4px;">Strategis</div>
                            </div>

                            <!-- Proyek -->
                            <div style="background:var(--accent);border-radius:24px;padding:28px;position:relative;overflow:hidden;">
                                <div style="position:absolute;inset:0;background:linear-gradient(135deg,#3b5bdb,#7048e8);"></div>
                                <div style="position:relative;z-index:1;">
                                    <div style="font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:rgba(255,255,255,0.6);margin-bottom:6px;">Proyek</div>
                                    <div style="font-family:'Syne',sans-serif;font-size:52px;font-weight:800;letter-spacing:-0.04em;line-height:1;color:white;">{{ $stats['total_proyek'] }}</div>
                                    <div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:4px;">Aktif berjalan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom scroll indicator -->
        <div style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;opacity:0.4;">
            <span style="font-size:10px;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;">Scroll</span>
            <div style="width:1px;height:40px;background:var(--ink);animation:scroll-line 2s infinite;">
                <style>@keyframes scroll-line{0%,100%{opacity:0.3;transform:scaleY(1)}50%{opacity:1;transform:scaleY(0.6)}}</style>
            </div>
        </div>
    </section>


    <!-- ══════════════════════════════════════
         BENTO GRID "KENAPA KAMI" SECTION
    ══════════════════════════════════════ -->
    <section class="py-32" style="background:var(--ink);">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-16 reveal">
                <div>
                    <div style="font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:rgba(255,255,255,0.35);margin-bottom:16px;">Keunggulan Kami</div>
                    <h2 style="font-family:'Syne',sans-serif;font-size:clamp(36px,5vw,60px);font-weight:800;letter-spacing:-0.03em;line-height:1.05;color:white;">Mengapa memilih<br><span style="background:linear-gradient(135deg,#4c6ef5,#845ef7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">TechNova?</span></h2>
                </div>
                <p style="font-size:16px;line-height:1.75;color:rgba(255,255,255,0.45);max-width:340px;">Kami bukan sekadar vendor teknologi — kami adalah mitra pertumbuhan jangka panjang Anda.</p>
            </div>

            <!-- Bento grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Card 1 – Large -->
                <div class="md:col-span-2 reveal" style="transition-delay:0.1s;">
                    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:28px;padding:40px;height:100%;position:relative;overflow:hidden;transition:background 0.3s;" onmouseover="this.style.background='rgba(59,91,219,0.12)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                        <div style="position:absolute;top:-50px;right:-50px;width:200px;height:200px;border-radius:50%;background:rgba(59,91,219,0.12);filter:blur(60px);pointer-events:none;"></div>
                        <div style="width:48px;height:48px;background:rgba(59,91,219,0.2);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                            <svg style="width:24px;height:24px;color:#4c6ef5;" fill="none" stroke="#4c6ef5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <h3 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:700;color:white;margin-bottom:12px;letter-spacing:-0.02em;">Data-Driven Excellence</h3>
                        <p style="font-size:15px;line-height:1.75;color:rgba(255,255,255,0.5);">Setiap keputusan didukung data yang akurat dan terintegrasi. Platform kami memastikan visibilitas penuh lintas divisi untuk pengambilan keputusan yang lebih cerdas dan cepat.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="reveal" style="transition-delay:0.2s;">
                    <div style="background:linear-gradient(135deg,#3b5bdb,#7048e8);border-radius:28px;padding:40px;height:100%;position:relative;overflow:hidden;">
                        <div style="position:absolute;bottom:-30px;right:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,0.08);"></div>
                        <div style="width:48px;height:48px;background:rgba(255,255,255,0.15);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                            <svg style="width:24px;height:24px;" fill="none" stroke="white" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <h3 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:700;color:white;margin-bottom:12px;letter-spacing:-0.02em;">Agile & Fast</h3>
                        <p style="font-size:15px;line-height:1.75;color:rgba(255,255,255,0.7);">Metodologi agile memastikan proyek selesai tepat waktu dengan kualitas premium.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="reveal" style="transition-delay:0.3s;">
                    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:28px;padding:40px;position:relative;overflow:hidden;transition:background 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                        <div style="width:48px;height:48px;background:rgba(245,159,0,0.15);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                            <svg style="width:24px;height:24px;" fill="none" stroke="#f59f00" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                        <h3 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:700;color:white;margin-bottom:12px;letter-spacing:-0.02em;">Top Talent</h3>
                        <p style="font-size:15px;line-height:1.75;color:rgba(255,255,255,0.5);">Tim kami terdiri dari para ahli terpilih di bidangnya masing-masing.</p>
                    </div>
                </div>

                <!-- Card 4 – Wide -->
                <div class="md:col-span-2 reveal" style="transition-delay:0.4s;">
                    <div style="background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:28px;padding:40px;position:relative;overflow:hidden;transition:background 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.07)'" onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                        <div style="width:48px;height:48px;background:rgba(240,62,62,0.15);border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
                            <svg style="width:24px;height:24px;" fill="none" stroke="#f03e3e" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <h3 style="font-family:'Syne',sans-serif;font-size:26px;font-weight:700;color:white;margin-bottom:12px;letter-spacing:-0.02em;">Keamanan & Keandalan Tingkat Enterprise</h3>
                        <p style="font-size:15px;line-height:1.75;color:rgba(255,255,255,0.5);">Infrastruktur berstandar enterprise dengan uptime 99.9%, enkripsi end-to-end, dan audit keamanan berkala. Data Anda adalah prioritas utama kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ══════════════════════════════════════
         ABOUT / VISI-MISI SECTION
    ══════════════════════════════════════ -->
    <section class="py-32" style="background:var(--cream);">
        <div class="max-w-7xl mx-auto px-6 md:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">

                <!-- Image side -->
                <div class="img-frame reveal">
                    <img
                        src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80"
                        style="width:100%;border-radius:32px;box-shadow:0 32px 80px rgba(10,10,15,0.15);display:block;"
                        alt="TechNova Team"
                    >
                    <!-- Floating info card -->
                    <div style="position:absolute;bottom:-20px;right:-20px;background:white;border-radius:20px;padding:20px 28px;box-shadow:0 20px 50px rgba(10,10,15,0.12);z-index:10;">
                        <div style="font-family:'Syne',sans-serif;font-size:10px;font-weight:700;letter-spacing:0.12em;text-transform:uppercase;color:#9999aa;margin-bottom:4px;">Kepuasan Klien</div>
                        <div style="font-family:'Syne',sans-serif;font-size:32px;font-weight:800;color:var(--ink);letter-spacing:-0.03em;line-height:1;">98<span style="color:var(--accent);">%</span></div>
                        <div style="display:flex;gap:4px;margin-top:8px;">
                            @for($i=0;$i<5;$i++)
                            <svg style="width:14px;height:14px;color:#f59f00;" fill="#f59f00" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Text side -->
                <div class="reveal" style="transition-delay:0.15s;">
                    <div style="font-family:'Syne',sans-serif;font-size:11px;font-weight:700;letter-spacing:0.15em;text-transform:uppercase;color:var(--accent);margin-bottom:16px;">Tentang Kami</div>
                    <h2 style="font-family:'Syne',sans-serif;font-size:clamp(36px,4.5vw,54px);font-weight:800;letter-spacing:-0.03em;line-height:1.08;margin-bottom:24px;">Membangun Ekosistem Digital Bersama Para Ahli.</h2>
                    <p style="font-size:17px;line-height:1.8;color:#5a5a6e;margin-bottom:32px;">
                        Visi kami bukan sekadar menjadi yang terbaik, tapi menjadi yang paling <strong style="color:var(--ink);font-weight:600;">berdampak</strong>. Setiap baris kode, setiap strategi, dan setiap kolaborasi antar divisi berkontribusi nyata pada kemajuan industri digital Indonesia.
                    </p>

                    <div class="grid grid-cols-2 gap-4 mb-10">
                        <div style="background:white;border-radius:20px;padding:24px;border:1px solid rgba(10,10,15,0.07);">
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:var(--ink);margin-bottom:8px;">🎯 Visi</div>
                            <p style="font-size:13px;line-height:1.65;color:#6b6b80;">Inovasi tanpa henti untuk masa depan digital Indonesia yang lebih cerah.</p>
                        </div>
                        <div style="background:white;border-radius:20px;padding:24px;border:1px solid rgba(10,10,15,0.07);">
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:var(--ink);margin-bottom:8px;">🤝 Misi</div>
                            <p style="font-size:13px;line-height:1.65;color:#6b6b80;">Integritas data dan kolaborasi antar divisi yang solid dan berkelanjutan.</p>
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:16px;">
                        <div style="display:flex;">
                            @foreach(['bg-blue-400','bg-indigo-400','bg-purple-400','bg-pink-400'] as $color)
                            <div style="width:36px;height:36px;border-radius:50%;border:2px solid white;background:linear-gradient(135deg,#667eea,#764ba2);margin-left:-8px;first:margin-left:0;" class="first:ml-0"></div>
                            @endforeach
                        </div>
                        <div>
                            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:13px;color:var(--ink);">{{ $stats['total_karyawan'] }}+ Profesional</div>
                            <div style="font-size:12px;color:#9999aa;">siap melayani Anda</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ══════════════════════════════════════
         CTA SECTION
    ══════════════════════════════════════ -->
    <section class="py-12 px-6 reveal">
        <div class="max-w-5xl mx-auto">
            <div style="background:linear-gradient(135deg,#0a0a0f 0%,#1c1c3e 50%,#0a0a0f 100%);border-radius:40px;padding:80px;text-align:center;position:relative;overflow:hidden;">
                <!-- Background accent -->
                <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:500px;height:300px;background:rgba(59,91,219,0.15);border-radius:50%;filter:blur(80px);pointer-events:none;"></div>

                <div class="relative" style="position:relative;z-index:1;">
                    <div class="badge" style="margin:0 auto 24px;display:inline-flex;background:rgba(59,91,219,0.15);border-color:rgba(59,91,219,0.3);">
                        <span class="badge-dot"></span>
                        Mari berkolaborasi
                    </div>
                    <h2 style="font-family:'Syne',sans-serif;font-size:clamp(36px,5vw,60px);font-weight:800;color:white;letter-spacing:-0.03em;line-height:1.05;margin-bottom:20px;">Siap membawa bisnis Anda<br>ke level berikutnya?</h2>
                    <p style="font-size:17px;color:rgba(255,255,255,0.5);max-width:480px;margin:0 auto 40px;line-height:1.7;">Bergabunglah bersama ratusan perusahaan yang telah mempercayakan transformasi digital mereka kepada kami.</p>

                    <div class="flex flex-wrap gap-4 justify-center">
                        <a href="{{ route('proyek') }}" class="btn-primary">
                            <span>Mulai Proyek Sekarang →</span>
                        </a>
                        <a href="{{ route('karyawan') }}" style="display:inline-flex;align-items:center;gap:8px;padding:16px 32px;border-radius:100px;border:2px solid rgba(255,255,255,0.15);color:white;font-family:'Syne',sans-serif;font-weight:700;font-size:13px;letter-spacing:0.08em;transition:all 0.3s;" onmouseover="this.style.borderColor='rgba(255,255,255,0.4)'" onmouseout="this.style.borderColor='rgba(255,255,255,0.15)'">
                            Kenali Tim Kami
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div style="padding-bottom:48px;"></div>

</div>
@endsection