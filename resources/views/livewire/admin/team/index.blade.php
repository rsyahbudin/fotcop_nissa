<?php

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Volt\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;

new #[Layout('components.layouts.app')] class extends Component {
    /** @var Collection<int, TeamMember> */
    public Collection $members;

    public bool $showForm = false;
    public ?TeamMember $editingMember = null;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('required|string|max:255')]
    public string $position = '';

    #[Validate('nullable|string')]
    public string $bio = '';

    #[Validate('nullable|url')]
    public string $photo = '';

    #[Validate('required|integer|min:0')]
    public int $sort_order = 0;

    #[Validate('boolean')]
    public bool $is_active = true;

    public function mount(): void
    {
        $this->loadMembers();
    }

    public function loadMembers(): void
    {
        $this->members = TeamMember::sorted()->get();
    }

    public function create(): void
    {
        $this->reset(['name', 'position', 'bio', 'photo', 'sort_order', 'is_active', 'editingMember']);
        $this->is_active = true;
        $this->showForm = true;
    }

    public function edit(TeamMember $member): void
    {
        $this->editingMember = $member;
        $this->name = $member->name;
        $this->position = $member->position;
        $this->bio = $member->bio ?? '';
        $this->photo = $member->photo ?? '';
        $this->sort_order = $member->sort_order;
        $this->is_active = $member->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'position' => $this->position,
            'bio' => $this->bio ?: null,
            'photo' => $this->photo ?: null,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];

        if ($this->editingMember) {
            $this->editingMember->update($data);
        } else {
            TeamMember::create($data);
        }

        $this->showForm = false;
        $this->loadMembers();
    }

    public function delete(TeamMember $member): void
    {
        $member->delete();
        $this->loadMembers();
    }

    public function cancel(): void
    {
        $this->showForm = false;
        $this->reset(['name', 'position', 'bio', 'photo', 'sort_order', 'is_active', 'editingMember']);
    }
}; ?>

<div>
    <div class="py-6 px-4 sm:px-6 lg:px-8 max-w-4xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl" level="1">Team Members</flux:heading>
            @unless ($showForm)
                <flux:button wire:click="create" variant="primary" icon="plus">Add Member</flux:button>
            @endunless
        </div>

        @if ($showForm)
            <div class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 p-6 mb-6">
                <flux:heading size="lg" class="mb-4">{{ $editingMember ? 'Edit Member' : 'New Team Member' }}</flux:heading>
                <form wire:submit="save" class="space-y-4">
                    <div class="grid md:grid-cols-2 gap-4">
                        <flux:field>
                            <flux:label>Name *</flux:label>
                            <flux:input wire:model="name" placeholder="Budi Santoso" />
                            <flux:error name="name" />
                        </flux:field>
                        <flux:field>
                            <flux:label>Position *</flux:label>
                            <flux:input wire:model="position" placeholder="Founder & CEO" />
                            <flux:error name="position" />
                        </flux:field>
                    </div>
                    <flux:field>
                        <flux:label>Bio</flux:label>
                        <flux:textarea wire:model="bio" rows="2" placeholder="Short bio..." />
                        <flux:error name="bio" />
                    </flux:field>
                    <flux:field>
                        <flux:label>Photo URL</flux:label>
                        <flux:input wire:model="photo" placeholder="https://..." />
                        <flux:error name="photo" />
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
                                <span class="text-sm">Active</span>
                            </div>
                        </flux:field>
                    </div>
                    <div class="flex gap-2">
                        <flux:button type="submit" variant="primary">{{ $editingMember ? 'Update' : 'Create' }}</flux:button>
                        <flux:button type="button" wire:click="cancel" variant="ghost">Cancel</flux:button>
                    </div>
                </form>
            </div>
        @endif

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($members as $member)
                <div wire:key="member-{{ $member->id }}" class="bg-white dark:bg-zinc-900 rounded-xl border border-zinc-200 dark:border-zinc-700 overflow-hidden">
                    <div class="aspect-square bg-zinc-100 dark:bg-zinc-800">
                        @if ($member->photo)
                            <img src="{{ $member->photo }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-zinc-400">
                                <flux:icon name="user" class="size-16" />
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $member->name }}</h3>
                            @unless ($member->is_active)
                                <flux:badge variant="warning" size="sm">Inactive</flux:badge>
                            @endunless
                        </div>
                        <p class="text-sm text-blue-600 dark:text-blue-400">{{ $member->position }}</p>
                        @if ($member->bio)
                            <p class="text-sm text-zinc-500 mt-2 line-clamp-2">{{ $member->bio }}</p>
                        @endif
                        <div class="flex gap-2 mt-4">
                            <flux:button wire:click="edit({{ $member->id }})" size="sm" variant="ghost" icon="pencil" />
                            <flux:button wire:click="delete({{ $member->id }})" wire:confirm="Delete?" size="sm" variant="ghost" icon="trash" class="text-red-600" />
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-zinc-500">No team members found.</div>
            @endforelse
        </div>
    </div>
</div>
