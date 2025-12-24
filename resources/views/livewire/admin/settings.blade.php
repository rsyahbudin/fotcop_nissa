<?php

use App\Models\Setting;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    // General
    #[Validate('required|string|max:255')]
    public string $site_name = '';

    #[Validate('nullable|string|max:255')]
    public string $tagline = '';

    #[Validate('nullable|string')]
    public string $description = '';

    // Contact
    #[Validate('nullable|string|max:50')]
    public string $phone = '';

    #[Validate('nullable|email|max:255')]
    public string $email = '';

    #[Validate('nullable|string')]
    public string $address = '';

    #[Validate('nullable|string|max:20')]
    public string $whatsapp = '';

    #[Validate('nullable|string|max:100')]
    public string $operating_hours = '';

    // Social
    #[Validate('nullable|url|max:500')]
    public string $facebook = '';

    #[Validate('nullable|url|max:500')]
    public string $instagram = '';

    #[Validate('nullable|url|max:500')]
    public string $youtube = '';

    // Marketplace
    #[Validate('nullable|url|max:500')]
    public string $shopee_url = '';

    #[Validate('nullable|url|max:500')]
    public string $tokopedia_url = '';

    // Stats
    #[Validate('nullable|string|max:20')]
    public string $years_experience = '';

    #[Validate('nullable|string|max:20')]
    public string $projects_completed = '';

    #[Validate('nullable|string|max:20')]
    public string $quality_rate = '';

    public function mount(): void
    {
        $settings = Setting::allAsArray();

        $this->site_name = $settings['site_name'] ?? '';
        $this->tagline = $settings['tagline'] ?? '';
        $this->description = $settings['description'] ?? '';
        $this->phone = $settings['phone'] ?? '';
        $this->email = $settings['email'] ?? '';
        $this->address = $settings['address'] ?? '';
        $this->whatsapp = $settings['whatsapp'] ?? '';
        $this->operating_hours = $settings['operating_hours'] ?? '';
        $this->facebook = $settings['facebook'] ?? '';
        $this->instagram = $settings['instagram'] ?? '';
        $this->youtube = $settings['youtube'] ?? '';
        $this->shopee_url = $settings['shopee_url'] ?? '';
        $this->tokopedia_url = $settings['tokopedia_url'] ?? '';
        $this->years_experience = $settings['years_experience'] ?? '';
        $this->projects_completed = $settings['projects_completed'] ?? '';
        $this->quality_rate = $settings['quality_rate'] ?? '';
    }

    public function save(): void
    {
        $this->validate();

        // General
        Setting::set('site_name', $this->site_name, 'text', 'general');
        Setting::set('tagline', $this->tagline, 'text', 'general');
        Setting::set('description', $this->description, 'textarea', 'general');

        // Contact
        Setting::set('phone', $this->phone, 'text', 'contact');
        Setting::set('email', $this->email, 'text', 'contact');
        Setting::set('address', $this->address, 'textarea', 'contact');
        Setting::set('whatsapp', $this->whatsapp, 'text', 'contact');
        Setting::set('operating_hours', $this->operating_hours, 'text', 'contact');

        // Social
        Setting::set('facebook', $this->facebook, 'url', 'social');
        Setting::set('instagram', $this->instagram, 'url', 'social');
        Setting::set('youtube', $this->youtube, 'url', 'social');

        // Marketplace
        Setting::set('shopee_url', $this->shopee_url, 'url', 'marketplace');
        Setting::set('tokopedia_url', $this->tokopedia_url, 'url', 'marketplace');

        // Stats
        Setting::set('years_experience', $this->years_experience, 'text', 'stats');
        Setting::set('projects_completed', $this->projects_completed, 'text', 'stats');
        Setting::set('quality_rate', $this->quality_rate, 'text', 'stats');

        session()->flash('message', 'Settings saved successfully!');
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <flux:heading size="xl" level="1" class="mb-6">Site Settings</flux:heading>

        @if (session('message'))
            <flux:callout variant="success" class="mb-6">
                {{ session('message') }}
            </flux:callout>
        @endif

        <form wire:submit="save" class="space-y-8">
            {{-- General Settings --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">General</flux:heading>
                <div class="grid gap-4">
                    <flux:field>
                        <flux:label>Site Name</flux:label>
                        <flux:input wire:model="site_name" placeholder="Nissa Fotcop" />
                        <flux:error name="site_name" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Tagline</flux:label>
                        <flux:input wire:model="tagline" placeholder="Solusi Digital Printing Profesional" />
                        <flux:error name="tagline" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Description</flux:label>
                        <flux:textarea wire:model="description" rows="3" placeholder="Deskripsi singkat bisnis Anda..." />
                        <flux:error name="description" />
                    </flux:field>
                </div>
            </div>

            {{-- Contact Settings --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">Contact Information</flux:heading>
                <div class="grid gap-4 md:grid-cols-2">
                    <flux:field>
                        <flux:label>Phone</flux:label>
                        <flux:input wire:model="phone" placeholder="+62 812 3456 7890" />
                        <flux:error name="phone" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Email</flux:label>
                        <flux:input type="email" wire:model="email" placeholder="hello@example.com" />
                        <flux:error name="email" />
                    </flux:field>

                    <flux:field>
                        <flux:label>WhatsApp Number (without +)</flux:label>
                        <flux:input wire:model="whatsapp" placeholder="6281234567890" />
                        <flux:error name="whatsapp" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Operating Hours</flux:label>
                        <flux:input wire:model="operating_hours" placeholder="Sen - Sab, 08:00 - 17:00" />
                        <flux:error name="operating_hours" />
                    </flux:field>

                    <flux:field class="md:col-span-2">
                        <flux:label>Address</flux:label>
                        <flux:textarea wire:model="address" rows="2" placeholder="Jl. Percetakan No. 123, Jakarta" />
                        <flux:error name="address" />
                    </flux:field>
                </div>
            </div>

            {{-- Social Media --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">Social Media</flux:heading>
                <div class="grid gap-4">
                    <flux:field>
                        <flux:label>Facebook URL</flux:label>
                        <flux:input wire:model="facebook" placeholder="https://facebook.com/yourpage" />
                        <flux:error name="facebook" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Instagram URL</flux:label>
                        <flux:input wire:model="instagram" placeholder="https://instagram.com/yourpage" />
                        <flux:error name="instagram" />
                    </flux:field>

                    <flux:field>
                        <flux:label>YouTube URL</flux:label>
                        <flux:input wire:model="youtube" placeholder="https://youtube.com/c/yourchannel" />
                        <flux:error name="youtube" />
                    </flux:field>
                </div>
            </div>

            {{-- Marketplace --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">Marketplace Links</flux:heading>
                <div class="grid gap-4">
                    <flux:field>
                        <flux:label>Shopee Store URL</flux:label>
                        <flux:input wire:model="shopee_url" placeholder="https://shopee.co.id/yourstore" />
                        <flux:error name="shopee_url" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Tokopedia Store URL</flux:label>
                        <flux:input wire:model="tokopedia_url" placeholder="https://tokopedia.com/yourstore" />
                        <flux:error name="tokopedia_url" />
                    </flux:field>
                </div>
            </div>

            {{-- Statistics --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <flux:heading size="lg" class="mb-4">Statistics (for About page)</flux:heading>
                <div class="grid gap-4 md:grid-cols-3">
                    <flux:field>
                        <flux:label>Years Experience</flux:label>
                        <flux:input wire:model="years_experience" placeholder="8+" />
                        <flux:error name="years_experience" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Projects Completed</flux:label>
                        <flux:input wire:model="projects_completed" placeholder="10k+" />
                        <flux:error name="projects_completed" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Quality Rate</flux:label>
                        <flux:input wire:model="quality_rate" placeholder="100%" />
                        <flux:error name="quality_rate" />
                    </flux:field>
                </div>
            </div>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                    Save Settings
                </flux:button>
            </div>
        </form>
    </div>
</div>
