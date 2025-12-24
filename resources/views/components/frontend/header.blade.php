@php
    $siteName = \App\Models\Setting::get('site_name', 'Nissa Fotcop');
@endphp

<header class="sticky top-0 z-50 flex items-center justify-between border-b border-slate-200/80 dark:border-gray-800 bg-white/90 backdrop-blur-md dark:bg-[#101922]/90 px-6 py-4 lg:px-20 transition-all">
    <div class="flex items-center gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-4">
            <div class="flex size-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                <span class="material-symbols-outlined text-3xl">print</span>
            </div>
            <h2 class="text-xl font-extrabold leading-tight tracking-tight">{{ $siteName }}</h2>
        </a>
    </div>

    <div class="hidden lg:flex flex-1 justify-end gap-10 items-center">
        <nav class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-primary' : 'text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-white' }} transition-colors">
                Home
            </a>
            <a href="{{ route('services') }}" class="text-sm font-semibold {{ request()->routeIs('services') ? 'text-primary' : 'text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-white' }} transition-colors">
                Layanan
            </a>
            <a href="{{ route('portfolio') }}" class="text-sm font-semibold {{ request()->routeIs('portfolio') ? 'text-primary' : 'text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-white' }} transition-colors">
                Portofolio
            </a>
            <a href="{{ route('about') }}" class="text-sm font-semibold {{ request()->routeIs('about') ? 'text-primary' : 'text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-white' }} transition-colors">
                Tentang Kami
            </a>
            <a href="{{ route('contact') }}" class="text-sm font-semibold {{ request()->routeIs('contact') ? 'text-primary' : 'text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-white' }} transition-colors">
                Kontak
            </a>
        </nav>
        <a href="{{ route('contact') }}" class="flex cursor-pointer items-center justify-center overflow-hidden rounded-full h-11 px-7 bg-primary hover:bg-primary-dark shadow-lg shadow-primary/30 transition-all transform hover:-translate-y-0.5 text-white text-sm font-bold">
            <span class="truncate">Hubungi Kami</span>
        </a>
    </div>

    {{-- Mobile menu button --}}
    <button id="mobile-menu-toggle" class="lg:hidden p-2 text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:hover:bg-gray-800 rounded-lg transition-colors">
        <span class="material-symbols-outlined">menu</span>
    </button>
</header>

{{-- Mobile menu --}}
<div id="mobile-menu" class="hidden lg:hidden fixed inset-0 z-[60] bg-white dark:bg-[#101922]">
    <div class="flex justify-between items-center px-6 py-4 border-b border-slate-200 dark:border-gray-800">
        <h2 class="text-xl font-extrabold">{{ $siteName }}</h2>
        <button id="mobile-menu-close" class="p-2 text-slate-600 dark:text-gray-300 hover:bg-slate-100 dark:hover:bg-gray-800 rounded-lg">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>
    <nav class="flex flex-col p-6 gap-4">
        <a href="{{ route('home') }}" class="text-lg font-semibold py-2">Home</a>
        <a href="{{ route('services') }}" class="text-lg font-semibold py-2">Layanan</a>
        <a href="{{ route('portfolio') }}" class="text-lg font-semibold py-2">Portofolio</a>
        <a href="{{ route('about') }}" class="text-lg font-semibold py-2">Tentang Kami</a>
        <a href="{{ route('contact') }}" class="text-lg font-semibold py-2">Kontak</a>
        <a href="{{ route('contact') }}" class="mt-4 flex items-center justify-center rounded-full h-12 px-7 bg-primary text-white text-base font-bold">
            Hubungi Kami
        </a>
    </nav>
</div>

<script>
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.remove('hidden');
    });
    document.getElementById('mobile-menu-close')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.add('hidden');
    });
</script>
