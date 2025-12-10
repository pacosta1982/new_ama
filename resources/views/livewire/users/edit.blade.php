<?php

use App\Models\User;
use App\Models\Role;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};

new #[Layout('components.layouts.app'), Title('Edit User')] class extends Component {
    public User $user;
    public string $name = '';
    public array $selectedRoles = [];

    /**
     * Mount the component.
     */
    public function mount(User $user): void
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->selectedRoles = $user->roles->pluck('id')->toArray();
    }

    /**
     * Get all available roles.
     */
    public function with(): array
    {
        return [
            'allRoles' => Role::all(),
        ];
    }

    /**
     * Update the user information.
     */
    public function updateUser(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'selectedRoles' => ['array'],
            'selectedRoles.*' => ['exists:roles,id'],
        ]);

        $this->user->update(['name' => $validated['name']]);
        $this->user->roles()->sync($this->selectedRoles);

        session()->flash('status', 'User updated successfully.');

        $this->redirect(route('users.index'), navigate: true);
    }

    /**
     * Cancel and go back to users list.
     */
    public function cancel(): void
    {
        $this->redirect(route('users.index'), navigate: true);
    }
}; ?>

<div class="flex h-full w-full flex-1 flex-col gap-4">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ __('Edit User') }}</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Update user information') }}</p>
        </div>
    </div>

    <div class="max-w-2xl">
        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-zinc-900">
            <div class="p-6">
                <form wire:submit="updateUser" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            {{ __('Name') }}
                        </label>
                        <input
                            type="text"
                            id="name"
                            wire:model="name"
                            required
                            autofocus
                            class="w-full px-4 py-2 border border-neutral-300 dark:border-neutral-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        />
                        @error('name')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            {{ __('Roles') }}
                        </label>
                        <div class="space-y-2">
                            @forelse ($allRoles as $role)
                                <label class="flex items-center p-3 border border-neutral-300 dark:border-neutral-600 rounded-lg hover:bg-neutral-50 dark:hover:bg-zinc-800 cursor-pointer transition-colors">
                                    <input
                                        type="checkbox"
                                        wire:model="selectedRoles"
                                        value="{{ $role->id }}"
                                        class="w-4 h-4 text-blue-600 bg-white dark:bg-zinc-800 border-neutral-300 dark:border-neutral-600 rounded focus:ring-blue-500 focus:ring-2"
                                    />
                                    <div class="ml-3">
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $role->name }}</span>
                                        @if($role->description)
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $role->description }}</p>
                                        @endif
                                    </div>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('No roles available.') }}</p>
                            @endforelse
                        </div>
                        @error('selectedRoles')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <button
                            type="button"
                            wire:click="cancel"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-zinc-800 rounded-lg transition-colors"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg transition-colors"
                        >
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
