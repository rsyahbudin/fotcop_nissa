<x-layouts.frontend title="Layanan - Nissa Fotcop">
    @php
        $whatsapp = \App\Models\Setting::get('whatsapp');
        $shopee = \App\Models\Setting::get('shopee_url');
        $tokopedia = \App\Models\Setting::get('tokopedia_url');

        $services = \App\Models\Service::active()->sorted()->with('category')->get();
        $features = \App\Models\Feature::active()->sorted()->take(4)->get();
        $testimonials = \App\Models\Testimonial::active()->sorted()->take(3)->get();
        $categories = \App\Models\Category::active()->sorted()->withCount('services')->get();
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
                            Solusi Cetak Digital <span class="text-primary">Terlengkap</span> untuk Bisnis Anda
                        </h1>
                    </div>
                    <p class="text-lg leading-relaxed text-slate-600 dark:text-slate-400 max-w-xl">
                        Kualitas cetak premium dengan teknologi terkini. Dari kartu nama hingga spanduk besar, kami siap melayani kebutuhan bisnis Anda dengan presisi tinggi.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2">
                        <a href="{{ route('portfolio') }}" class="flex items-center justify-center rounded-full h-12 px-8 bg-primary hover:bg-primary-dark shadow-lg shadow-primary/25 text-white text-base font-bold transition-all transform hover:-translate-y-1 active:scale-95">
                            Lihat Katalog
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

    {{-- Features --}}
    @if($features->count())
    <section class="bg-slate-50 dark:bg-[#15202b] py-20 px-6 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="mb-14 text-center max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold md:text-4xl dark:text-white tracking-tight">Teknologi & Keunggulan</h2>
                <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">Menggunakan standar industri terbaik untuk hasil cetak terbaik.</p>
            </div>
            <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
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

    {{-- Services List --}}
    <section class="bg-white dark:bg-[#101922] py-20 px-6 lg:px-20" id="services">
        <div class="mx-auto max-w-7xl">
            <div class="mb-12 text-center">
                <h2 class="text-3xl font-bold md:text-4xl dark:text-white tracking-tight">Daftar Layanan</h2>
            </div>

            <div class="flex flex-col gap-10">
                @foreach($services as $service)
                    <div class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-soft transition-all duration-300 hover:shadow-2xl hover:border-primary/20 dark:border-gray-700 dark:bg-[#1a2632] md:flex-row">
                        @if($service->image)
                            <div class="h-64 w-full md:h-auto md:w-1/3 xl:w-[360px] relative overflow-hidden">
                                <div class="absolute inset-0 h-full w-full bg-cover bg-center transition-transform duration-700 group-hover:scale-105" style="background-image: url('{{ $service->image }}');"></div>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-60"></div>
                            </div>
                        @endif
                        <div class="flex flex-1 flex-col justify-between p-8">
                            <div>
                                <div class="flex items-start justify-between mb-4">
                                    <div>
                                        <p class="mb-1 text-xs font-bold uppercase tracking-wider text-primary">{{ $service->subtitle ?? $service->category?->name ?? 'Layanan' }}</p>
                                        <h3 class="text-2xl font-bold text-slate-900 dark:text-white group-hover:text-primary transition-colors">{{ $service->title }}</h3>
                                    </div>
                                    @if($service->icon)
                                        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-50 text-slate-400 dark:bg-gray-800 dark:text-gray-500">
                                            <span class="material-symbols-outlined">{{ $service->icon }}</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-base leading-relaxed text-slate-600 dark:text-gray-300">{{ $service->description }}</p>

                                @if($service->specs && count($service->specs))
                                    <div class="mt-8 grid grid-cols-1 gap-y-4 gap-x-6 border-t border-slate-100 dark:border-gray-700 pt-6 sm:grid-cols-2">
                                        @foreach($service->specs as $spec)
                                            <div class="flex items-start gap-3">
                                                <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">check_circle</span>
                                                <div>
                                                    <span class="block text-xs font-bold uppercase text-slate-400 dark:text-gray-500">{{ $spec['label'] ?? '' }}</span>
                                                    <span class="text-sm font-medium text-slate-700 dark:text-gray-200">{{ $spec['value'] ?? '' }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="mt-8 flex flex-wrap gap-4">
                                @if($tokopedia)
                                    <a href="{{ $tokopedia }}" target="_blank" class="flex h-11 flex-1 min-w-[160px] items-center justify-center gap-2 rounded-full border border-[#42b549] bg-white text-[#42b549] hover:bg-[#42b549] hover:text-white transition-all duration-300 shadow-sm font-bold text-sm">
                                        <span class="material-symbols-outlined text-lg">shopping_bag</span>
                                        <span>Order Tokopedia</span>
                                    </a>
                                @endif
                                @if($shopee)
                                    <a href="{{ $shopee }}" target="_blank" class="flex h-11 flex-1 min-w-[160px] items-center justify-center gap-2 rounded-full border border-[#ee4d2d] bg-white text-[#ee4d2d] hover:bg-[#ee4d2d] hover:text-white transition-all duration-300 shadow-sm font-bold text-sm">
                                        <span class="material-symbols-outlined text-lg">shopping_basket</span>
                                        <span>Order Shopee</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    @if($testimonials->count())
    <section class="bg-slate-50 dark:bg-[#15202b] py-20 px-6 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold dark:text-white">Apa Kata Klien Kami</h2>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                @foreach($testimonials as $testimonial)
                    <div class="rounded-2xl bg-white dark:bg-[#101922] p-8 shadow-sm border border-slate-100 dark:border-gray-800">
                        <div class="flex gap-1 text-yellow-400 mb-4">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' {{ $i <= $testimonial->rating ? 1 : 0 }}">star</span>
                            @endfor
                        </div>
                        <p class="mb-6 text-base italic leading-relaxed text-slate-600 dark:text-gray-300">"{{ $testimonial->content }}"</p>
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">
                                {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $testimonial->name }}</p>
                                @if($testimonial->position)
                                    <p class="text-xs font-medium text-primary">{{ $testimonial->position }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.frontend>
