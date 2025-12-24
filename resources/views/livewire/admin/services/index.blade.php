<?php

use App\Models\Service;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, Service> */
    public Collection $services;

    public function mount(): void
    {
        $this->loadServices();
    }

    public function loadServices(): void
    {
        $this->services = Service::with('category')->sorted()->get();
    }

    public function delete(Service $service): void
    {
        $service->delete();
        $this->loadServices();
        session()->flash('message', 'Service deleted successfully.');
    }

    public function toggleActive(Service $service): void
    {
        $service->update(['is_active' => !$service->is_active]);
        $this->loadServices();
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Services</flux:heading>
            <flux:button href="{{ route('admin.services.create') }}" wire:navigate variant="primary" icon="plus">
                Add Service
            </flux:button>
        </div>

        @if (session('message'))
            <flux:callout variant="success" class="mb-6">
                {{ session('message') }}
            </flux:callout>
        @endif

        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold text-zinc-900 dark:text-zinc-100">Title</th>
                        <th class="px-6 py-3 text-left font-semibold text-zinc-900 dark:text-zinc-100">Category</th>
                        <th class="px-6 py-3 text-left font-semibold text-zinc-900 dark:text-zinc-100">Status</th>
                        <th class="px-6 py-3 text-right font-semibold text-zinc-900 dark:text-zinc-100">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($services as $service)
                        <tr wire:key="service-{{ $service->id }}" class="hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <td class="px-6 py-4">
                                <div class="font-medium text-zinc-900 dark:text-zinc-100">{{ $service->title }}</div>
                                <div class="text-zinc-500 text-xs">{{ $service->subtitle }}</div>
                            </td>
                            <td class="px-6 py-4 text-zinc-600 dark:text-zinc-400">
                                {{ $service->category?->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                <flux:badge :variant="$service->is_active ? 'success' : 'warning'" size="sm">
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </flux:badge>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <flux:button wire:click="toggleActive({{ $service->id }})" size="sm" variant="ghost">
                                        {{ $service->is_active ? 'Deactivate' : 'Activate' }}
                                    </flux:button>
                                    <flux:button href="{{ route('admin.services.edit', $service) }}" wire:navigate size="sm" variant="ghost" icon="pencil" />
                                    <flux:button wire:click="delete({{ $service->id }})" wire:confirm="Are you sure you want to delete this service?" size="sm" variant="ghost" icon="trash" class="text-red-600 hover:text-red-700" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-zinc-500">
                                No services found. <a href="{{ route('admin.services.create') }}" wire:navigate class="text-blue-600 hover:underline">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
