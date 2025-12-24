<x-layouts.frontend title="Portofolio - Nissa Fotcop">
    @php
        $whatsapp = \App\Models\Setting::get('whatsapp');
        $portfolios = \App\Models\Portfolio::with('category')->sorted()->get();
        $categories = \App\Models\Category::active()->sorted()->withCount('portfolios')->get();
        $featured = \App\Models\Portfolio::featured()->first();
    @endphp

    {{-- Hero --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl text-center">
            <h1 class="text-4xl font-extrabold tracking-tight lg:text-5xl text-slate-900 dark:text-white mb-4">
                Portofolio Kami
            </h1>
            <p class="text-lg text-slate-600 dark:text-slate-400 max-w-2xl mx-auto">
                Lihat hasil karya terbaik kami. Setiap proyek dikerjakan dengan standar kualitas tinggi dan presisi.
            </p>
        </div>
    </section>

    {{-- Featured Project --}}
    @if($featured)
    <section class="bg-slate-50 dark:bg-[#15202b] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            <div class="flex flex-col lg:flex-row gap-8 items-center">
                <div class="w-full lg:w-2/3">
                    <div class="aspect-video rounded-2xl overflow-hidden shadow-2xl">
                        <img src="{{ $featured->image }}" alt="{{ $featured->title }}" class="w-full h-full object-cover">
                    </div>
                </div>
                <div class="w-full lg:w-1/3">
                    <span class="inline-block px-3 py-1 mb-4 text-xs font-bold tracking-wider text-primary uppercase bg-blue-50 dark:bg-blue-900/30 rounded-full">Featured Project</span>
                    <h2 class="text-2xl font-bold text-slate-900 dark:text-white mb-4">{{ $featured->title }}</h2>
                    <p class="text-slate-600 dark:text-slate-400 mb-6">{{ $featured->description }}</p>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-primary text-white font-bold hover:bg-primary-dark transition-colors">
                            <span class="material-symbols-outlined">chat</span>
                            Tanya Tentang Proyek Ini
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Portfolio Grid --}}
    <section class="bg-white dark:bg-[#101922] px-6 py-16 lg:px-20">
        <div class="mx-auto max-w-7xl">
            {{-- Category Filter --}}
            @if($categories->count())
            <div class="mb-12">
                <div class="flex flex-wrap justify-center gap-2 p-1 bg-slate-100 dark:bg-gray-800 rounded-xl max-w-max mx-auto">
                    <button class="px-6 py-2.5 rounded-lg bg-white dark:bg-gray-700 shadow-sm text-sm font-bold text-primary dark:text-white transition-all" data-filter="all">
                        Semua
                    </button>
                    @foreach($categories as $category)
                        <button class="category-filter px-6 py-2.5 rounded-lg text-slate-600 hover:bg-white/50 hover:text-primary dark:text-gray-400 dark:hover:text-white transition-all text-sm font-bold" data-filter="{{ $category->slug }}">
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Grid --}}
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($portfolios as $portfolio)
                    <div class="portfolio-item group relative aspect-square overflow-hidden rounded-xl" data-category="{{ $portfolio->category?->slug ?? 'uncategorized' }}">
                        <img src="{{ $portfolio->image }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div>
                                <p class="text-white font-semibold">{{ $portfolio->title }}</p>
                                <p class="text-white/70 text-sm">{{ $portfolio->category?->name }}</p>
                            </div>
                        </div>
                        @if($portfolio->is_featured)
                            <div class="absolute top-2 right-2 px-2 py-1 bg-primary text-white text-xs font-bold rounded-full">
                                Featured
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-primary py-16 px-6 lg:px-20">
        <div class="mx-auto max-w-4xl text-center">
            <h2 class="text-3xl font-bold text-white md:text-4xl mb-4">Ingin Hasil Seperti Ini?</h2>
            <p class="text-lg text-white/80 mb-8">Hubungi kami untuk konsultasi gratis dan dapatkan penawaran terbaik.</p>
            @if($whatsapp)
                <a href="https://wa.me/{{ $whatsapp }}" target="_blank" class="inline-flex items-center gap-2 px-8 py-3 rounded-full bg-white text-primary font-bold hover:bg-slate-100 transition-colors">
                    <span class="material-symbols-outlined">chat</span>
                    Hubungi via WhatsApp
                </a>
            @endif
        </div>
    </section>

    <script>
        // Simple category filter
        document.querySelectorAll('[data-filter]').forEach(btn => {
            btn.addEventListener('click', function() {
                const filter = this.dataset.filter;

                // Update active state
                document.querySelectorAll('[data-filter]').forEach(b => {
                    b.classList.remove('bg-white', 'dark:bg-gray-700', 'shadow-sm', 'text-primary');
                    b.classList.add('text-slate-600');
                });
                this.classList.add('bg-white', 'dark:bg-gray-700', 'shadow-sm', 'text-primary');
                this.classList.remove('text-slate-600');

                // Filter items
                document.querySelectorAll('.portfolio-item').forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</x-layouts.frontend>
