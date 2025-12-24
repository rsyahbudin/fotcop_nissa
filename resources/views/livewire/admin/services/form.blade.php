<?php

use App\Models\Service;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    public ?Service $service = null;
    public bool $editing = false;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:255')]
    public string $subtitle = '';

    #[Validate('required|string')]
    public string $description = '';

    #[Validate('nullable|string|max:100')]
    public string $icon = '';

    #[Validate('nullable|url')]
    public string $image = '';

    #[Validate('nullable|exists:categories,id')]
    public ?int $category_id = null;

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    #[Validate('boolean')]
    public bool $is_active = true;

    // Specs
    /** @var array<int, array{label: string, value: string}> */
    public array $specs = [];

    /** @var Collection<int, Category> */
    public Collection $categories;

    public function mount(?Service $service = null): void
    {
        $this->categories = Category::active()->sorted()->get();

        if ($service && $service->exists) {
            $this->service = $service;
            $this->editing = true;
            $this->title = $service->title;
            $this->subtitle = $service->subtitle ?? '';
            $this->description = $service->description;
            $this->icon = $service->icon ?? '';
            $this->image = $service->image ?? '';
            $this->category_id = $service->category_id;
            $this->sort_order = $service->sort_order;
            $this->is_active = $service->is_active;
            $this->specs = $service->specs ?? [];
        }
    }

    public function addSpec(): void
    {
        $this->specs[] = ['label' => '', 'value' => ''];
    }

    public function removeSpec(int $index): void
    {
        unset($this->specs[$index]);
        $this->specs = array_values($this->specs);
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle ?: null,
            'description' => $this->description,
            'icon' => $this->icon ?: null,
            'image' => $this->image ?: null,
            'category_id' => $this->category_id,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'specs' => array_filter($this->specs, fn($spec) => !empty($spec['label']) || !empty($spec['value'])),
        ];

        if ($this->editing && $this->service) {
            $this->service->update($data);
            session()->flash('message', 'Service updated successfully.');
        } else {
            Service::create($data);
            session()->flash('message', 'Service created successfully.');
        }

        $this->redirect(route('admin.services'), navigate: true);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <flux:heading size="xl" level="1" class="mb-6">
            {{ $editing ? 'Edit Service' : 'Add Service' }}
        </flux:heading>

        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <div class="grid gap-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Title *</flux:label>
                            <flux:input wire:model="title" placeholder="Marketing Materials" />
                            <flux:error name="title" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Subtitle</flux:label>
                            <flux:input wire:model="subtitle" placeholder="Branding Essentials" />
                            <flux:error name="subtitle" />
                        </flux:field>
                    </div>

                    <flux:field>
                        <flux:label>Description *</flux:label>
                        <flux:textarea wire:model="description" rows="3" placeholder="Describe the service..." />
                        <flux:error name="description" />
                    </flux:field>

                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Icon (Material Symbols name)</flux:label>
                            <flux:input wire:model="icon" placeholder="style" />
                            <flux:error name="icon" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Category</flux:label>
                            <flux:select wire:model="category_id">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </flux:select>
                            <flux:error name="category_id" />
                        </flux:field>
                    </div>

                    <flux:field>
                        <flux:label>Image URL</flux:label>
                        <flux:input wire:model="image" placeholder="https://..." />
                        <flux:error name="image" />
                    </flux:field>

                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Sort Order</flux:label>
                            <flux:input type="number" wire:model="sort_order" min="0" />
                            <flux:error name="sort_order" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Status</flux:label>
                            <div class="flex items-center gap-2 mt-2">
                                <flux:switch wire:model="is_active" />
                                <span class="text-sm text-zinc-600 dark:text-zinc-400">Active</span>
                            </div>
                            <flux:error name="is_active" />
                        </flux:field>
                    </div>
                </div>
            </div>

            {{-- Specs --}}
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <div class="flex justify-between items-center mb-4">
                    <flux:heading size="lg">Specifications</flux:heading>
                    <flux:button type="button" wire:click="addSpec" size="sm" variant="ghost" icon="plus">
                        Add Spec
                    </flux:button>
                </div>

                @forelse ($specs as $index => $spec)
                    <div wire:key="spec-{{ $index }}" class="flex gap-4 mb-3">
                        <flux:input wire:model="specs.{{ $index }}.label" placeholder="Label (e.g. Bahan)" class="flex-1" />
                        <flux:input wire:model="specs.{{ $index }}.value" placeholder="Value (e.g. Art Carton 210gsm)" class="flex-1" />
                        <flux:button type="button" wire:click="removeSpec({{ $index }})" size="sm" variant="ghost" icon="x-mark" class="text-red-600" />
                    </div>
                @empty
                    <p class="text-sm text-zinc-500">No specifications added. Click "Add Spec" to add one.</p>
                @endforelse
            </div>

            <div class="flex justify-end gap-3">
                <flux:button type="button" href="{{ route('admin.services') }}" wire:navigate variant="ghost">
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary">
                    {{ $editing ? 'Update Service' : 'Create Service' }}
                </flux:button>
            </div>
        </form>
    </div>
</div>
