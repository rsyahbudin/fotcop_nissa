<?php

use App\Models\Portfolio;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    public ?Portfolio $portfolio = null;
    public bool $editing = false;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:255')]
    public string $subtitle = '';

    #[Validate('nullable|string')]
    public string $description = '';

    #[Validate('required|url')]
    public string $image = '';

    #[Validate('nullable|exists:categories,id')]
    public ?int $category_id = null;

    #[Validate('boolean')]
    public bool $is_featured = false;

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    /** @var Collection<int, Category> */
    public Collection $categories;

    public function mount(?Portfolio $portfolio = null): void
    {
        $this->categories = Category::active()->sorted()->get();

        if ($portfolio && $portfolio->exists) {
            $this->portfolio = $portfolio;
            $this->editing = true;
            $this->title = $portfolio->title;
            $this->subtitle = $portfolio->subtitle ?? '';
            $this->description = $portfolio->description ?? '';
            $this->image = $portfolio->image;
            $this->category_id = $portfolio->category_id;
            $this->is_featured = $portfolio->is_featured;
            $this->sort_order = $portfolio->sort_order;
        }
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle ?: null,
            'description' => $this->description ?: null,
            'image' => $this->image,
            'category_id' => $this->category_id,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
        ];

        if ($this->editing && $this->portfolio) {
            $this->portfolio->update($data);
            session()->flash('message', 'Portfolio updated successfully.');
        } else {
            Portfolio::create($data);
            session()->flash('message', 'Portfolio created successfully.');
        }

        $this->redirect(route('admin.portfolios'), navigate: true);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <flux:heading size="xl" level="1" class="mb-6">
            {{ $editing ? 'Edit Portfolio' : 'Add Portfolio' }}
        </flux:heading>

        <form wire:submit="save" class="space-y-6">
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                <div class="grid gap-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Title *</flux:label>
                            <flux:input wire:model="title" placeholder="Corporate Summit Kit" />
                            <flux:error name="title" />
                        </flux:field>

                        <flux:field>
                            <flux:label>Subtitle</flux:label>
                            <flux:input wire:model="subtitle" placeholder="Featured Project" />
                            <flux:error name="subtitle" />
                        </flux:field>
                    </div>

                    <flux:field>
                        <flux:label>Description</flux:label>
                        <flux:textarea wire:model="description" rows="3" placeholder="Describe the project..." />
                        <flux:error name="description" />
                    </flux:field>

                    <flux:field>
                        <flux:label>Image URL *</flux:label>
                        <flux:input wire:model="image" placeholder="https://..." />
                        <flux:error name="image" />
                        @if ($image)
                            <div class="mt-2">
                                <img src="{{ $image }}" alt="Preview" class="h-32 rounded-lg object-cover">
                            </div>
                        @endif
                    </flux:field>

                    <div class="grid md:grid-cols-2 gap-4">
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

                        <flux:field>
                            <flux:label>Sort Order</flux:label>
                            <flux:input type="number" wire:model="sort_order" min="0" />
                            <flux:error name="sort_order" />
                        </flux:field>
                    </div>

                    <flux:field>
                        <div class="flex items-center gap-2">
                            <flux:switch wire:model="is_featured" />
                            <span class="text-sm text-zinc-600 dark:text-zinc-400">Featured Project</span>
                        </div>
                        <flux:error name="is_featured" />
                    </flux:field>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <flux:button type="button" href="{{ route('admin.portfolios') }}" wire:navigate variant="ghost">
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary">
                    {{ $editing ? 'Update Portfolio' : 'Create Portfolio' }}
                </flux:button>
            </div>
        </form>
    </div>
</div>
