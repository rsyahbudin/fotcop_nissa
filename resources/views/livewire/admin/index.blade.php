<?php

use App\Models\Category;
use App\Models\Feature;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    public int $servicesCount = 0;
    public int $portfoliosCount = 0;
    public int $categoriesCount = 0;
    public int $featuresCount = 0;
    public int $testimonialsCount = 0;
    public int $teamCount = 0;
    public string $siteName = '';

    public function mount(): void
    {
        $this->servicesCount = Service::count();
        $this->portfoliosCount = Portfolio::count();
        $this->categoriesCount = Category::count();
        $this->featuresCount = Feature::count();
        $this->testimonialsCount = Testimonial::count();
        $this->teamCount = TeamMember::count();
        $this->siteName = Setting::get('site_name', 'Nissa Fotcop');
    }
}; ?>

<div class="py-6 px-4 sm:px-6 lg:px-8">
    <flux:heading size="xl" level="1" class="mb-6">Dashboard</flux:heading>
    <flux:text class="mb-8 text-zinc-600 dark:text-zinc-400">
        Selamat datang di panel admin {{ $siteName }}. Kelola konten website Anda dari sini.
    </flux:text>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        {{-- Services --}}
        <a href="{{ route('admin.services') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-600">
                    <flux:icon name="briefcase" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $servicesCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Services</flux:text>
                </div>
            </div>
        </a>

        {{-- Portfolios --}}
        <a href="{{ route('admin.portfolios') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900/30 text-green-600">
                    <flux:icon name="photo" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $portfoliosCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Portfolios</flux:text>
                </div>
            </div>
        </a>

        {{-- Categories --}}
        <a href="{{ route('admin.categories') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900/30 text-purple-600">
                    <flux:icon name="folder" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $categoriesCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Categories</flux:text>
                </div>
            </div>
        </a>

        {{-- Features --}}
        <a href="{{ route('admin.features') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-600">
                    <flux:icon name="sparkles" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $featuresCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Features</flux:text>
                </div>
            </div>
        </a>

        {{-- Testimonials --}}
        <a href="{{ route('admin.testimonials') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-rose-100 dark:bg-rose-900/30 text-rose-600">
                    <flux:icon name="chat-bubble-left" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $testimonialsCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Testimonials</flux:text>
                </div>
            </div>
        </a>

        {{-- Team --}}
        <a href="{{ route('admin.team') }}" wire:navigate class="block p-6 bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:border-blue-500 dark:hover:border-blue-500 transition-colors">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-cyan-100 dark:bg-cyan-900/30 text-cyan-600">
                    <flux:icon name="users" class="size-6" />
                </div>
                <div>
                    <flux:heading size="lg">{{ $teamCount }}</flux:heading>
                    <flux:text class="text-zinc-500">Team Members</flux:text>
                </div>
            </div>
        </a>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-8">
        <flux:heading size="lg" class="mb-4">Quick Actions</flux:heading>
        <div class="flex flex-wrap gap-3">
            <flux:button href="{{ route('admin.settings') }}" wire:navigate icon="cog-6-tooth" variant="outline">
                Site Settings
            </flux:button>
            <flux:button href="{{ route('home') }}" target="_blank" icon="arrow-top-right-on-square" variant="outline">
                View Website
            </flux:button>
        </div>
    </div>
</div>
