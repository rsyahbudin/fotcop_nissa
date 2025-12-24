<?php

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, Testimonial> */
    public Collection $testimonials;

    public bool $showForm = false;
    public ?Testimonial $editingTestimonial = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|string|max:255')]
    public string $position = '';

    #[Validate('required|string')]
    public string $content = '';

    #[Validate('required|integer|min:1|max:5')]
    public int $rating = 5;

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    #[Validate('boolean')]
    public bool $is_active = true;

    public function mount(): void
    {
        $this->loadTestimonials();
    }

    public function loadTestimonials(): void
    {
        $this->testimonials = Testimonial::sorted()->get();
    }

    public function create(): void
    {
        $this->reset(['name', 'position', 'content', 'rating', 'sort_order', 'is_active', 'editingTestimonial']);
        $this->rating = 5;
        $this->is_active = true;
        $this->showForm = true;
    }

    public function edit(Testimonial $testimonial): void
    {
        $this->editingTestimonial = $testimonial;
        $this->name = $testimonial->name;
        $this->position = $testimonial->position ?? '';
        $this->content = $testimonial->content;
        $this->rating = $testimonial->rating;
        $this->sort_order = $testimonial->sort_order;
        $this->is_active = $testimonial->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'position' => $this->position ?: null,
            'content' => $this->content,
            'rating' => $this->rating,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingTestimonial) {
            $this->editingTestimonial->update($data);
        } else {
            Testimonial::create($data);
        }

        $this->showForm = false;
        $this->loadTestimonials();
    }

    public function delete(Testimonial $testimonial): void
    {
        $testimonial->delete();
        $this->loadTestimonials();
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->reset(['name', 'position', 'content', 'rating', 'sort_order', 'is_active', 'editingTestimonial']);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Testimonials</flux:heading>
            @unless ($showForm)
                <flux:button wire:click="create" variant="primary" icon="plus">Add Testimonial</flux:button>
            @endunless
        </div>

        @if ($showForm)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 mb-6">
                <flux:heading size="lg" class="mb-4">{{ $editingTestimonial ? 'Edit Testimonial' : 'New Testimonial' }}</flux:heading>
                <form wire:submit="save" class="space-y-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Name *</flux:label>
                            <flux:input wire:model="name" placeholder="John Doe" />
                            <flux:error name="name" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Position</flux:label>
                            <flux:input wire:model="position" placeholder="Marketing Manager" />
                            <flux:error name="position" />
                        </flux:field>
                    </div>
                    <flux:field>
                        <flux:label>Testimonial *</flux:label>
                        <flux:textarea wire:model="content" rows="3" placeholder="What did they say..." />
                        <flux:error name="content" />
                    </flux:field>
                    <div class="grid md:grid-cols-3 gap-4">
                        <flux:field>
                            <flux:label>Rating</flux:label>
                            <flux:select wire:model="rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Stars</option>
                                @endfor
                            </flux:select>
                            <flux:error name="rating" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Sort Order</flux:label>
                            <flux:input type="number" wire:model="sort_order" min="0" />
                            <flux:error name="sort_order" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Status</flux:label>
                            <div class="flex items-center gap-2 mt-2">
                                <flux:switch wire:model="is_active" />
                                <span class="text-sm">Active</span>
                            </div>
                        </flux:field>
                    </div>
                    <div class="flex gap-2">
                        <flux:button type="submit" variant="primary">{{ $editingTestimonial ? 'Update' : 'Create' }}</flux:button>
                        <flux:button type="button" wire:click="cancel" variant="ghost">Cancel</flux:button>
                    </div>
                </form>
            </div>
        @endif

        <div class="grid gap-4">
            @forelse ($testimonials as $testimonial)
                <div wire:key="test-{{ $testimonial->id }}" class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6">
                    <div class="flex gap-1 text-yellow-400 mb-3">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="text-sm">{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                        @endfor
                    </div>
                    <p class="text-zinc-600 dark:text-zinc-300 italic mb-4">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $testimonial->name }}</p>
                            @if ($testimonial->position)
                                <p class="text-sm text-zinc-500">{{ $testimonial->position }}</p>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            @unless ($testimonial->is_active)
                                <flux:badge variant="warning" size="sm">Inactive</flux:badge>
                            @endunless
                            <flux:button wire:click="edit({{ $testimonial->id }})" size="sm" variant="ghost" icon="pencil" />
                            <flux:button wire:click="delete({{ $testimonial->id }})" wire:confirm="Delete?" size="sm" variant="ghost" icon="trash" class="text-red-600" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-zinc-500">No testimonials found.</div>
            @endforelse
        </div>
    </div>
</div>
