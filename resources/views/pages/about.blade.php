<x-layouts.frontend title="Tentang Kami - Nissa Fotcop">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Nissa Fotcop');
        $yearsExp = \App\Models\Setting::get('years_experience', '8+');
        $projects = \App\Models\Setting::get('projects_completed', '10k+');
        $quality = \App\Models\Setting::get('quality_rate', '100%');
        $whatsapp = \App\Models\Setting::get('whatsapp');

        $team = \App\Models\TeamMember::active()->sorted()->get();
    @endphp

    {{-- Hero --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <div class="lg:w-1/2">
                    <span class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-wider text-primary uppercase bg-blue-50 dark:bg-blue-900/30 rounded-full">Tentang Kami</span>
                    <h1 class="text-4xl font-extrabold tracking-tight lg:text-5xl text-slate-900 dark:text-white mb-6">
                        Mitra Percetakan Digital Terpercaya
                    </h1>
                    <p class="text-lg text-slate-600 dark:text-slate-400 mb-8">
                        {{ $siteName }} hadir sebagai solusi percetakan digital profesional yang mengutamakan kualitas, kecepatan, dan kepuasan pelanggan. Dengan pengalaman bertahun-tahun, kami telah melayani ribuan klien dari berbagai industri.
                    </p>
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-[#1a2632]">
                            <p class="text-3xl font-extrabold text-primary">{{ $yearsExp }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Tahun Pengalaman</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-[#1a2632]">
                            <p class="text-3xl font-extrabold text-primary">{{ $projects }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Proyek Selesai</p>
                        </div>
                        <div class="text-center p-4 rounded-xl bg-slate-50 dark:bg-[#1a2632]">
                            <p class="text-3xl font-extrabold text-primary">{{ $quality }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-400">Kepuasan</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="aspect-square rounded-2xl bg-cover bg-center shadow-2xl" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAbvJXxRYiMdNBK0SYbc9qrjmr-_RZtk0vNVQ-yUOYv4f_2VC5gRluOOl7ylNzd4NHI_RAspXJaMZVlCNixDqGEgEDtIBgre2c63PQGHbAo-M9priCMuCtkIA0WhoBYIsNH3B-WLHdmyoV4JxcUpeRGwrBEyQUExJQ8LS7xxvcIFQgtijA1k9tzKDeVdDabzbVHesGLilABLbsHjNBPjARMMkP2pEubAGAwkjs68KpE5YgbEq_bX3ZRc5_jqVFVf9z2t7kBKUgLJ-el');"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="bg-slate-50 dark:bg-[#15202b] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="p-8 rounded-2xl bg-white dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <span class="material-symbols-outlined text-2xl">visibility</span>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Visi</h2>
                    </div>
                    <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                        Menjadi mitra percetakan digital terdepan yang menghadirkan solusi cetak berkualitas tinggi, inovatif, dan terjangkau untuk mendukung kesuksesan bisnis klien di seluruh Indonesia.
                    </p>
                </div>
                <div class="p-8 rounded-2xl bg-white dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary">
                            <span class="material-symbols-outlined text-2xl">rocket_launch</span>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Misi</h2>
                    </div>
                    <ul class="text-slate-600 dark:text-slate-400 space-y-3">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                            Memberikan hasil cetak berkualitas premium dengan harga kompetitif
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                            Mengutamakan kepuasan pelanggan dalam setiap layanan
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                            Terus berinovasi dengan teknologi percetakan terbaru
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Core Values --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Nilai Inti Kami</h2>
            </div>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="text-center p-6 rounded-2xl bg-slate-50 dark:bg-[#1a2632]">
                    <div class="flex size-16 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900/30 text-primary mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">verified</span>
                    </div>
                    <h3 class="font-bold mb-2">Kualitas</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Standar tinggi dalam setiap hasil cetak</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-slate-50 dark:bg-[#1a2632]">
                    <div class="flex size-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">bolt</span>
                    </div>
                    <h3 class="font-bold mb-2">Kecepatan</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Pengerjaan cepat tanpa kompromi</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-slate-50 dark:bg-[#1a2632]">
                    <div class="flex size-16 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900/30 text-purple-600 mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">handshake</span>
                    </div>
                    <h3 class="font-bold mb-2">Kepercayaan</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Mitra yang bisa diandalkan</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-slate-50 dark:bg-[#1a2632]">
                    <div class="flex size-16 items-center justify-center rounded-full bg-amber-100 dark:bg-amber-900/30 text-amber-600 mx-auto mb-4">
                        <span class="material-symbols-outlined text-3xl">lightbulb</span>
                    </div>
                    <h3 class="font-bold mb-2">Inovasi</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">Teknologi dan metode terbaru</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Team --}}
    @if($team->count())
    <section class="bg-slate-50 dark:bg-[#15202b] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-900 dark:text-white">Tim Kami</h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">Profesional berpengalaman yang siap membantu Anda</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($team as $member)
                    <div class="text-center">
                        <div class="aspect-square w-48 mx-auto rounded-full overflow-hidden bg-slate-200 dark:bg-gray-700 mb-4">
                            @if($member->photo)
                                <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400">
                                    <span class="material-symbols-outlined text-6xl">person</span>
                                </div>
                            @endif
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 dark:text-white">{{ $member->name }}</h3>
                        <p class="text-primary font-medium">{{ $member->position }}</p>
                        @if($member->bio)
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ $member->bio }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="bg-primary py-16 px-6 lg:px-20">
        <div class="mx-auto max-w-4xl text-center">
            <h2 class="text-3xl font-bold text-white md:text-4xl mb-4">Mari Bekerja Sama</h2>
            <p class="text-lg text-white/80 mb-8">Hubungi kami untuk diskusi kebutuhan cetak Anda.</p>
            @if($whatsapp)
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-white text-primary font-bold hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined">chat</span>
                    Hubungi Kami
                </a>
            @endif
        </div>
    </section>
</x-layouts.frontend>
