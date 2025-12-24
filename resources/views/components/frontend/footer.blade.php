@php
    $siteName = \App\Models\Setting::get('site_name', 'Nissa Fotcop');
    $phone = \App\Models\Setting::get('phone');
    $email = \App\Models\Setting::get('email');
    $address = \App\Models\Setting::get('address');
    $instagram = \App\Models\Setting::get('instagram');
    $facebook = \App\Models\Setting::get('facebook');
    $whatsapp = \App\Models\Setting::get('whatsapp');
@endphp

<footer class="bg-white dark:bg-[#101922] border-t border-slate-200 dark:border-gray-800 py-12 px-6 lg:px-20">
    <div class="mx-auto max-w-7xl">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            {{-- Brand --}}
            <div class="md:col-span-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="material-symbols-outlined text-3xl text-primary">print</span>
                    <span class="text-xl font-extrabold tracking-tight">{{ $siteName }}</span>
                </div>
                <p class="text-sm text-slate-600 dark:text-gray-400 mb-4">
                    Mitra percetakan digital terdepan untuk kebutuhan branding bisnis Anda.
                </p>
                <div class="flex gap-4">
                    @if($instagram)
                        <a href="{{ $instagram }}" target="_blank" class="text-slate-400 hover:text-primary transition-colors">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if($facebook)
                        <a href="{{ $facebook }}" target="_blank" class="text-slate-400 hover:text-primary transition-colors">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Quick Links --}}
            <div>
                <h3 class="font-bold mb-4">Menu</h3>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-gray-400">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-primary transition-colors">Layanan</a></li>
                    <li><a href="{{ route('portfolio') }}" class="hover:text-primary transition-colors">Portofolio</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-primary transition-colors">Kontak</a></li>
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h3 class="font-bold mb-4">Kontak</h3>
                <ul class="space-y-2 text-sm text-slate-600 dark:text-gray-400">
                    @if($phone)
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">phone</span>
                            {{ $phone }}
                        </li>
                    @endif
                    @if($email)
                        <li class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">mail</span>
                            {{ $email }}
                        </li>
                    @endif
                    @if($address)
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-base mt-0.5">location_on</span>
                            <span>{{ $address }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Order --}}
            <div>
                <h3 class="font-bold mb-4">Order Sekarang</h3>
                <div class="flex flex-col gap-3">
                    @if($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-green-500 text-white text-sm font-semibold hover:bg-green-600 transition-colors">
                            <span class="material-symbols-outlined text-lg">chat</span>
                            WhatsApp
                        </a>
                    @endif
                    @php
                        $shopee = \App\Models\Setting::get('shopee_url');
                        $tokopedia = \App\Models\Setting::get('tokopedia_url');
                    @endphp
                    @if($shopee)
                        <a href="{{ $shopee }}" target="_blank" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-[#ee4d2d] text-[#ee4d2d] text-sm font-semibold hover:bg-[#ee4d2d] hover:text-white transition-colors">
                            Shopee
                        </a>
                    @endif
                    @if($tokopedia)
                        <a href="{{ $tokopedia }}" target="_blank" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-[#42b549] text-[#42b549] text-sm font-semibold hover:bg-[#42b549] hover:text-white transition-colors">
                            Tokopedia
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-slate-200 dark:border-gray-800 pt-6 text-center text-xs text-slate-500 dark:text-gray-600">
            © {{ date('Y') }} {{ $siteName }}. All rights reserved.
        </div>
    </div>
</footer>
