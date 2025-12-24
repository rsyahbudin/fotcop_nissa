<?php

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Illuminate\Support\Str;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, Category> */
    public Collection $categories;

    public bool $showForm = false;
    public ?Category $editingCategory = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    #[Validate('boolean')]
    public bool $is_active = true;

    public function mount(): void
    {
        $this->loadCategories();
    }

    public function loadCategories(): void
    {
        $this->categories = Category::withCount(['services', 'portfolios'])->sorted()->get();
    }

    public function create(): void
    {
        $this->reset(['name', 'sort_order', 'is_active', 'editingCategory']);
        $this->is_active = true;
        $this->showForm = true;
    }

    public function edit(Category $category): void
    {
        $this->editingCategory = $category;
        $this->name = $category->name;
        $this->sort_order = $category->sort_order;
        $this->is_active = $category->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingCategory) {
            $this->editingCategory->update($data);
        } else {
            Category::create($data);
        }

        $this->showForm = false;
        $this->reset(['name', 'sort_order', 'is_active', 'editingCategory']);
        $this->loadCategories();
    }

    public function delete(Category $category): void
    {
        $category->delete();
        $this->loadCategories();
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->reset(['name', 'sort_order', 'is_active', 'editingCategory']);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Categories</flux:heading>
            @unless ($showForm)
                <flux:button wire:click="create" variant="primary" icon="plus">Add Category</flux:button>
            @endunless
        </div>

        @if ($showForm)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 mb-6">
                <flux:heading size="lg" class="mb-4">{{ $editingCategory ? 'Edit Category' : 'New Category' }}</flux:heading>
                <form wire:submit="save" class="space-y-4">
                    <div class="grid md:grid-cols-3 gap-4">
                        <flux:field class="md:col-span-2">
                            <flux:label>Name *</flux:label>
                            <flux:input wire:model="name" placeholder="Lanyards" />
                            <flux:error name="name" />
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
                        <flux:button type="submit" variant="primary">{{ $editingCategory ? 'Update' : 'Create' }}</flux:button>
                        <flux:button type="button" wire:click="cancel" variant="ghost">Cancel</flux:button>
                    </div>
                </form>
            </div>
        @endif

        <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-zinc-50 dark:bg-zinc-800">
                    <tr>
                        <th class="px-6 py-3 text-left font-semibold">Name</th>
                        <th class="px-6 py-3 text-left font-semibold">Services</th>
                        <th class="px-6 py-3 text-left font-semibold">Portfolios</th>
                        <th class="px-6 py-3 text-left font-semibold">Status</th>
                        <th class="px-6 py-3 text-right font-semibold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($categories as $category)
                        <tr wire:key="cat-{{ $category->id }}">
                            <td class="px-6 py-4 font-medium">{{ $category->name }}</td>
                            <td class="px-6 py-4">{{ $category->services_count }}</td>
                            <td class="px-6 py-4">{{ $category->portfolios_count }}</td>
                            <td class="px-6 py-4">
                                <flux:badge :variant="$category->is_active ? 'success' : 'warning'" size="sm">
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </flux:badge>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <flux:button wire:click="edit({{ $category->id }})" size="sm" variant="ghost" icon="pencil" />
                                <flux:button wire:click="delete({{ $category->id }})" wire:confirm="Delete this category?" size="sm" variant="ghost" icon="trash" class="text-red-600" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">No categories found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
