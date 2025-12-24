<?php

use App\Models\Feature;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, Feature> */
    public Collection $features;

    public bool $showForm = false;
    public ?Feature $editingFeature = null;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('required|string')]
    public string $description = '';

    #[Validate('nullable|string|max:100')]
    public string $icon = '';

    #[Validate('required|string|max:50')]
    public string $color = 'blue';

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    #[Validate('boolean')]
    public bool $is_active = true;

    public function mount(): void
    {
        $this->loadFeatures();
    }

    public function loadFeatures(): void
    {
        $this->features = Feature::sorted()->get();
    }

    public function create(): void
    {
        $this->reset(['title', 'description', 'icon', 'color', 'sort_order', 'is_active', 'editingFeature']);
        $this->color = 'blue';
        $this->is_active = true;
        $this->showForm = true;
    }

    public function edit(Feature $feature): void
    {
        $this->editingFeature = $feature;
        $this->title = $feature->title;
        $this->description = $feature->description;
        $this->icon = $feature->icon ?? '';
        $this->color = $feature->color;
        $this->sort_order = $feature->sort_order;
        $this->is_active = $feature->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'icon' => $this->icon ?: null,
            'color' => $this->color,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingFeature) {
            $this->editingFeature->update($data);
        } else {
            Feature::create($data);
        }

        $this->showForm = false;
        $this->loadFeatures();
    }

    public function delete(Feature $feature): void
    {
        $feature->delete();
        $this->loadFeatures();
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->reset(['title', 'description', 'icon', 'color', 'sort_order', 'is_active', 'editingFeature']);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Features</flux:heading>
            @unless ($showForm)
                <flux:button wire:click="create" variant="primary" icon="plus">Add Feature</flux:button>
            @endunless
        </div>

        @if ($showForm)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 mb-6">
                <flux:heading size="lg" class="mb-4">{{ $editingFeature ? 'Edit Feature' : 'New Feature' }}</flux:heading>
                <form wire:submit="save" class="space-y-4">
                    <flux:field>
                        <flux:label>Title *</flux:label>
                        <flux:input wire:model="title" placeholder="Premium Quality" />
                        <flux:error name="title" />
                    </flux:field>
                    <flux:field>
                        <flux:label>Description *</flux:label>
                        <flux:textarea wire:model="description" rows="2" placeholder="Describe this feature..." />
                        <flux:error name="description" />
                    </flux:field>
                    <div class="grid md:grid-cols-3 gap-4">
                        <flux:field>
                            <flux:label>Icon (Material Symbols)</flux:label>
                            <flux:input wire:model="icon" placeholder="verified" />
                            <flux:error name="icon" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Color</flux:label>
                            <flux:select wire:model="color">
                                <option value="blue">Blue</option>
                                <option value="green">Green</option>
                                <option value="amber">Amber</option>
                                <option value="purple">Purple</option>
                                <option value="rose">Rose</option>
                                <option value="cyan">Cyan</option>
                            </flux:select>
                            <flux:error name="color" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Sort Order</flux:label>
                            <flux:input type="number" wire:model="sort_order" min="0" />
                            <flux:error name="sort_order" />
                        </flux:field>
                    </div>
                    <flux:field>
                        <div class="flex items-center gap-2">
                            <flux:switch wire:model="is_active" />
                            <span class="text-sm">Active</span>
                        </div>
                    </flux:field>
                    <div class="flex gap-2">
                        <flux:button type="submit" variant="primary">{{ $editingFeature ? 'Update' : 'Create' }}</flux:button>
                        <flux:button type="button" wire:click="cancel" variant="ghost">Cancel</flux:button>
                    </div>
                </form>
            </div>
        @endif

        <div class="grid gap-4">
            @forelse ($features as $feature)
                <div wire:key="feat-{{ $feature->id }}" class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-4 flex items-start gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-{{ $feature->color }}-100 dark:bg-{{ $feature->color }}-900/30 text-{{ $feature->color }}-600 shrink-0">
                        @if ($feature->icon)
                            <span class="material-symbols-outlined">{{ $feature->icon }}</span>
                        @else
                            <flux:icon name="sparkles" class="size-6" />
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $feature->title }}</h3>
                            @unless ($feature->is_active)
                                <flux:badge variant="warning" size="sm">Inactive</flux:badge>
                            @endunless
                        </div>
                        <p class="text-sm text-zinc-500 mt-1">{{ $feature->description }}</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <flux:button wire:click="edit({{ $feature->id }})" size="sm" variant="ghost" icon="pencil" />
                        <flux:button wire:click="delete({{ $feature->id }})" wire:confirm="Delete?" size="sm" variant="ghost" icon="trash" class="text-red-600" />
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-zinc-500">No features found.</div>
            @endforelse
        </div>
    </div>
</div>
