<x-layouts.frontend title="Nissa Fotcop - Solusi Digital Printing Profesional">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Nissa Fotcop');
        $tagline = \App\Models\Setting::get('tagline', 'Solusi Digital Printing Profesional');
        $description = \App\Models\Setting::get('description', 'Mitra percetakan digital terdepan untuk kebutuhan branding bisnis Anda.');
        $whatsapp = \App\Models\Setting::get('whatsapp');
        $shopee = \App\Models\Setting::get('shopee_url');
        $tokopedia = \App\Models\Setting::get('tokopedia_url');

        $features = \App\Models\Feature::active()->sorted()->take(4)->get();
        $services = \App\Models\Service::active()->sorted()->with('category')->take(4)->get();
        $portfolios = \App\Models\Portfolio::sorted()->take(6)->get();
    @endphp

    {{-- Hero Section --}}
    <section class="relative bg-white dark:bg-[#101922] px-6 py-16 lg:px-20 lg:py-24 overflow-hidden">
        <div class="absolute top-0 right-0 -mr-20 -mt-20 size-[500px] rounded-full bg-primary/5 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl">
            <div class="flex flex-col gap-12 lg:flex-row lg:items-center lg:gap-20">
                <div class="flex flex-col gap-8 lg:w-1/2">
                    <div>
                        <span class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-wider text-primary uppercase bg-blue-50 dark:bg-blue-900/30 rounded-full">Digital Printing Professional</span>
                        <h1 class="text-4xl font-extrabold leading-[1.15] tracking-tight lg:text-6xl text-slate-900 dark:text-white">
                            {{ $tagline }}
                        </h1>
                    </div>
                    <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400 max-w-xl">
                        {{ $description }}
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('services') }}" class="flex items-center justify-center rounded-full h-12 px-8 bg-primary hover:bg-primary-dark shadow-lg shadow-primary/25 text-white text-base font-bold transition-all transform hover:-translate-y-1 active:scale-95">
                            Lihat Layanan
                        </a>
                        @if($whatsapp)
                            <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="flex items-center justify-center rounded-full h-12 px-8 bg-white border border-slate-200 hover:border-slate-300 hover:bg-slate-50 dark:bg-white/5 dark:border-gray-700 dark:hover:bg-white/10 text-slate-900 dark:text-white text-base font-bold transition-all active:scale-95">
                                Konsultasi Gratis
                            </a>
                        @endif
                    </div>
                </div>
                <div class="w-full lg:w-1/2">
                    <div class="aspect-[4/3] w-full rounded-2xl bg-cover bg-center shadow-2xl shadow-slate-200 dark:shadow-none ring-1 ring-slate-900/5" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuAbvJXxRYiMdNBK0SYbc9qrjmr-_RZtk0vNVQ-yUOYv4f_2VC5gRluOOl7ylNzd4NHI_RAspXJaMZVlCNixDqGEgEDtIBgre2c63PQGHbAo-M9priCMuCtkIA0WhoBYIsNH3B-WLHdmyoV4JxcUpeRGwrBEyQUExJQ8LS7xxvcIFQgtijA1k9tzKDeVdDabzbVHesGLilABLbsHjNBPjARMMkP2pEubAGAwkjs68KpE5YgbEq_bX3ZRc5_jqVFVf9z2t7kBKUgLJ-el');"></div>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Section --}}
    @if($features->count())
    <section class="bg-slate-50 dark:bg-[#15202b] py-20 px-6 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="mb-14 text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold md:text-4xl dark:text-white tracking-tight">Mengapa Memilih Kami</h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Keunggulan yang membedakan kami dari yang lain.</p>
            </div>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-{{ min($features->count(), 4) }}">
                @foreach($features as $feature)
                    <div class="group flex flex-col items-center text-center p-6 rounded-2xl bg-white dark:bg-[#1e2936] shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-slate-100 dark:border-gray-800">
                        <div class="mb-5 flex size-16 items-center justify-center rounded-full bg-blue-50 text-primary group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                            <span class="material-symbols-outlined text-3xl">{{ $feature->icon ?? 'verified' }}</span>
                        </div>
                        <h3 class="mb-3 text-lg font-bold dark:text-white">{{ $feature->title }}</h3>
                        <p class="text-sm leading-relaxed text-slate-500 dark:text-gray-400">{{ $feature->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Services Preview --}}
    @if($services->count())
    <section class="bg-white dark:bg-[#101922] py-20 px-6 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="mb-14 text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold md:text-4xl dark:text-white tracking-tight">Layanan Kami</h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Berbagai solusi cetak untuk kebutuhan bisnis Anda.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($services as $service)
                    <div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft transition-all duration-300 hover:shadow-2xl hover:border-primary/20 dark:border-gray-700 dark:bg-[#1a2632]">
                        @if($service->image)
                            <div class="h-48 w-full relative overflow-hidden">
                                <div class="absolute inset-0 h-full w-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('{{ $service->image }}');"></div>
                            </div>
                        @endif
                        <div class="p-6">
                            <p class="mb-1 text-xs font-bold uppercase tracking-wider text-primary">{{ $service->category?->name ?? 'Layanan' }}</p>
                            <h3 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">{{ $service->title }}</h3>
                            <p class="mt-2 text-sm text-slate-600 dark:text-gray-300 line-clamp-2">{{ $service->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-slate-200 hover:border-primary text-slate-700 dark:text-white hover:text-primary font-semibold transition-colors">
                    Lihat Semua Layanan
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- Portfolio Preview --}}
    @if($portfolios->count())
    <section class="bg-slate-50 dark:bg-[#15202b] py-20 px-6 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="mb-14 text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold md:text-4xl dark:text-white tracking-tight">Hasil Karya Kami</h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Beberapa proyek yang telah kami kerjakan.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($portfolios as $portfolio)
                    <div class="group relative aspect-square overflow-hidden rounded-xl">
                        <img src="{{ $portfolio->image }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div>
                                <p class="text-white font-semibold">{{ $portfolio->title }}</p>
                                <p class="text-white/70 text-sm">{{ $portfolio->category?->name }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full border border-slate-200 dark:border-gray-700 hover:border-primary text-slate-700 dark:text-white hover:text-primary font-semibold transition-colors">
                    Lihat Portofolio Lengkap
                    <span class="material-symbols-outlined text-lg">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
    @endif

    {{-- CTA Section --}}
    <section class="bg-primary py-16 px-6 lg:px-20">
        <div class="mx-auto max-w-4xl text-center">
            <h2 class="text-3xl font-bold text-white md:text-4xl mb-4">Siap Mewujudkan Ide Anda?</h2>
            <p class="text-lg text-white/80 mb-8">Hubungi kami sekarang atau langsung order via marketplace favorit Anda.</p>
            <div class="flex flex-wrap justify-center gap-4">
                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="flex items-center gap-2 px-8 py-3 rounded-full bg-white text-primary font-bold hover:bg-slate-100 transition-colors">
                        <span class="material-symbols-outlined">chat</span>
                        WhatsApp
                    </a>
                @endif
                @if($shopee)
                    <a href="{{ $shopee }}" target="_blank" class="flex items-center gap-2 px-8 py-3 rounded-full border-2 border-white text-white font-bold hover:bg-white hover:text-primary transition-colors">
                        Order Shopee
                    </a>
                @endif
                @if($tokopedia)
                    <a href="{{ $tokopedia }}" target="_blank" class="flex items-center gap-2 px-8 py-3 rounded-full border-2 border-white text-white font-bold hover:bg-white hover:text-primary transition-colors">
                        Order Tokopedia
                    </a>
                @endif
            </div>
        </div>
    </section>
</x-layouts.frontend>
