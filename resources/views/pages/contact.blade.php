<x-layouts.frontend title="Kontak - Nissa Fotcop">
    @php
        $siteName = \App\Models\Setting::get('site_name', 'Nissa Fotcop');
        $phone = \App\Models\Setting::get('phone');
        $email = \App\Models\Setting::get('email');
        $address = \App\Models\Setting::get('address');
        $whatsapp = \App\Models\Setting::get('whatsapp');
        $operatingHours = \App\Models\Setting::get('operating_hours');
        $shopee = \App\Models\Setting::get('shopee_url');
        $tokopedia = \App\Models\Setting::get('tokopedia_url');
        $instagram = \App\Models\Setting::get('instagram');
        $facebook = \App\Models\Setting::get('facebook');
        $mapEmbed = \App\Models\Setting::get('map_embed');
    @endphp

    {{-- Hero --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl text-center">
            <h1 class="text-4xl font-extrabold tracking-tight lg:text-5xl text-slate-900 dark:text-white mb-4">
                Hubungi Kami
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Siap membantu kebutuhan cetak Anda. Pilih cara yang paling nyaman untuk menghubungi kami.
            </p>
        </div>
    </section>

    {{-- Order Options --}}
    <section class="bg-slate-50 dark:bg-[#15202b] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">Pesan Sekarang</h2>
                <p class="mt-2 text-slate-600 dark:text-slate-400">Langsung order via marketplace atau hubungi kami</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                @if($whatsapp)
                    <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="flex flex-col items-center p-8 rounded-2xl bg-white dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800 hover:border-green-500 hover:shadow-lg transition-all group">
                        <div class="flex size-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30 text-green-600 mb-4 group-hover:bg-green-500 group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-3xl">chat</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">WhatsApp</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 text-center">Respon cepat & konsultasi langsung</p>
                    </a>
                @endif
                @if($tokopedia)
                    <a href="{{ $tokopedia }}" target="_blank" class="flex flex-col items-center p-8 rounded-2xl bg-white dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800 hover:border-[#42b549] hover:shadow-lg transition-all group">
                        <div class="flex size-16 items-center justify-center rounded-full bg-green-100 dark:bg-green-900/30 text-[#42b549] mb-4 group-hover:bg-[#42b549] group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-3xl">shopping_bag</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Tokopedia</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 text-center">Order via Tokopedia Official Store</p>
                    </a>
                @endif
                @if($shopee)
                    <a href="{{ $shopee }}" target="_blank" class="flex flex-col items-center p-8 rounded-2xl bg-white dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800 hover:border-[#ee4d2d] hover:shadow-lg transition-all group">
                        <div class="flex size-16 items-center justify-center rounded-full bg-orange-100 dark:bg-orange-900/30 text-[#ee4d2d] mb-4 group-hover:bg-[#ee4d2d] group-hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-3xl">shopping_basket</span>
                        </div>
                        <h3 class="font-bold text-lg mb-2">Shopee</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 text-center">Order via Shopee Official Store</p>
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Contact Info --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Informasi Kontak</h2>
                    <div class="space-y-6">
                        @if($phone)
                            <div class="flex items-start gap-4">
                                <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary shrink-0">
                                    <span class="material-symbols-outlined">phone</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Telepon</h3>
                                    <p class="text-slate-600 dark:text-slate-400">{{ $phone }}</p>
                                </div>
                            </div>
                        @endif
                        @if($email)
                            <div class="flex items-start gap-4">
                                <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary shrink-0">
                                    <span class="material-symbols-outlined">mail</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Email</h3>
                                    <p class="text-slate-600 dark:text-slate-400">{{ $email }}</p>
                                </div>
                            </div>
                        @endif
                        @if($address)
                            <div class="flex items-start gap-4">
                                <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary shrink-0">
                                    <span class="material-symbols-outlined">location_on</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Alamat</h3>
                                    <p class="text-slate-600 dark:text-slate-400">{{ $address }}</p>
                                </div>
                            </div>
                        @endif
                        @if($operatingHours)
                            <div class="flex items-start gap-4">
                                <div class="flex size-12 items-center justify-center rounded-full bg-primary/10 text-primary shrink-0">
                                    <span class="material-symbols-outlined">schedule</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-slate-900 dark:text-white">Jam Operasional</h3>
                                    <p class="text-slate-600 dark:text-slate-400">{{ $operatingHours }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Social Media --}}
                    @if($instagram || $facebook)
                        <div class="mt-8 pt-8 border-t border-slate-200 dark:border-gray-700">
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-4">Ikuti Kami</h3>
                            <div class="flex gap-4">
                                @if($instagram)
                                    <a href="{{ $instagram }}" target="_blank" class="flex size-12 items-center justify-center rounded-full bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-slate-400 hover:bg-primary hover:text-white transition-colors">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                    </a>
                                @endif
                                @if($facebook)
                                    <a href="{{ $facebook }}" target="_blank" class="flex size-12 items-center justify-center rounded-full bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-slate-400 hover:bg-primary hover:text-white transition-colors">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Map or Guidelines --}}
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-8">Panduan File Desain</h2>
                    <div class="p-6 rounded-2xl bg-slate-50 dark:bg-[#1a2632] border border-slate-100 dark:border-gray-800">
                        <p class="text-slate-600 dark:text-slate-400 mb-4">Untuk hasil cetak terbaik, pastikan file desain Anda memenuhi kriteria:</p>
                        <ul class="space-y-3 text-sm text-slate-600 dark:text-slate-400">
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                                <span><strong>Resolusi:</strong> Minimal 300 DPI untuk hasil tajam</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                                <span><strong>Color Mode:</strong> CMYK untuk cetak offset/digital</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                                <span><strong>Bleed:</strong> Tambahkan 3mm bleed area di sekeliling desain</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                                <span><strong>Format:</strong> PDF, AI, CDR, atau PSD (high resolution)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="material-symbols-outlined text-primary text-lg mt-0.5">check_circle</span>
                                <span><strong>Font:</strong> Convert ke outline/curve untuk menghindari font error</span>
                            </li>
                        </ul>
                    </div>

                    @if($mapEmbed)
                        <div class="mt-8">
                            <h3 class="font-semibold text-slate-900 dark:text-white mb-4">Lokasi Kami</h3>
                            <div class="aspect-video rounded-2xl overflow-hidden">
                                {!! $mapEmbed !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-layouts.frontend>
