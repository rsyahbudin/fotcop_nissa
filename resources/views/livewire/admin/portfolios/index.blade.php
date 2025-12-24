<?php

use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, Portfolio> */
    public Collection $portfolios;

    public function mount(): void
    {
        $this->loadPortfolios();
    }

    public function loadPortfolios(): void
    {
        $this->portfolios = Portfolio::with('category')->sorted()->get();
    }

    public function delete(Portfolio $portfolio): void
    {
        $portfolio->delete();
        $this->loadPortfolios();
        session()->flash('message', 'Portfolio deleted successfully.');
    }

    public function toggleFeatured(Portfolio $portfolio): void
    {
        $portfolio->update(['is_featured' => !$portfolio->is_featured]);
        $this->loadPortfolios();
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Portfolios</flux:heading>
            <flux:button href="{{ route('admin.portfolios.create') }}" wire:navigate variant="primary" icon="plus">
                Add Portfolio
            </flux:button>
        </div>

        @if (session('message'))
            <flux:callout variant="success" class="mb-6">
                {{ session('message') }}
            </flux:callout>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($portfolios as $portfolio)
                <div wire:key="portfolio-{{ $portfolio->id }}" class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden group">
                    <div class="aspect-video bg-zinc-100 dark:bg-zinc-800 relative">
                        @if ($portfolio->image)
                            <img src="{{ $portfolio->image }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                <flux:icon name="photo" class="size-12" />
                            </div>
                        @endif
                        @if ($portfolio->is_featured)
                            <div class="absolute top-2 left-2">
                                <flux:badge variant="warning" size="sm">Featured</flux:badge>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $portfolio->title }}</h3>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $portfolio->category?->name ?? 'Uncategorized' }}</p>
                        <div class="flex gap-2 mt-4">
                            <flux:button wire:click="toggleFeatured({{ $portfolio->id }})" size="sm" variant="ghost">
                                {{ $portfolio->is_featured ? 'Unfeature' : 'Feature' }}
                            </flux:button>
                            <flux:button href="{{ route('admin.portfolios.edit', $portfolio) }}" wire:navigate size="sm" variant="ghost" icon="pencil" />
                            <flux:button wire:click="delete({{ $portfolio->id }})" wire:confirm="Are you sure?" size="sm" variant="ghost" icon="trash" class="text-red-600" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-zinc-500">
                    No portfolios found. <a href="{{ route('admin.portfolios.create') }}" wire:navigate class="text-blue-600 hover:underline">Create one</a>
                </div>
            @endforelse
        </div>
    </div>
</div>
