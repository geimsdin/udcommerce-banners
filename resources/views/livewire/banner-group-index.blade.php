<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">{{ __('Banner Manager') }}</flux:heading>
            <flux:subheading>{{ __('Manage your banner groups and banners') }}</flux:subheading>
        </div>
        <flux:button variant="primary" icon="plus" :href="route('banner-manager.groups.create')" wire:navigate>
            {{ __('Create Group') }}
        </flux:button>
    </div>

    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            {{ session('message') }}
        </flux:callout>
    @endif

    <flux:card>
        <div class="space-y-4">
            {{-- Search & View Toggle --}}
            <div class="flex items-end justify-between gap-4">
                <div class="flex-1 max-w-md">
                    <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass"
                        :placeholder="__('Search by name or slug...')" />
                </div>
                <div class="flex bg-zinc-100 dark:bg-zinc-800 rounded-lg p-1">
                    <button wire:click="$set('view', 'grid')"
                        class="cursor-pointer p-2 rounded-md transition-colors {{ $view === 'grid' ? 'bg-white dark:bg-zinc-700 shadow-sm text-zinc-900 dark:text-zinc-100' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}"
                        title="{{ __('Grid View') }}">
                        <flux:icon.squares-2x2 class="size-5" />
                    </button>
                    <button wire:click="$set('view', 'list')"
                        class="cursor-pointer p-2 rounded-md transition-colors {{ $view === 'list' ? 'bg-white dark:bg-zinc-700 shadow-sm text-zinc-900 dark:text-zinc-100' : 'text-zinc-500 hover:text-zinc-700 dark:hover:text-zinc-300' }}"
                        title="{{ __('List View') }}">
                        <flux:icon.list-bullet class="size-5" />
                    </button>
                </div>
            </div>

            {{-- Groups Content --}}
            @if($groups->isEmpty())
                <div class="text-center py-12 text-zinc-500">
                    <flux:icon.rectangle-group class="mx-auto size-12 text-zinc-300 dark:text-zinc-600" />
                    <p class="mt-2">{{ __('No banner groups found.') }}</p>
                    <flux:button variant="primary" size="sm" :href="route('banner-manager.groups.create')" wire:navigate
                        class="mt-4">
                        {{ __('Create your first group') }}
                    </flux:button>
                </div>
            @else
                @if($view === 'list')
                    {{-- List View --}}
                    <flux:table>
                        <flux:table.columns>
                            <flux:table.column>{{ __('Name') }}</flux:table.column>
                            <flux:table.column>{{ __('Status') }}</flux:table.column>
                            <flux:table.column>{{ __('Description') }}</flux:table.column>
                            <flux:table.column>{{ __('Total') }}</flux:table.column>
                            <flux:table.column>{{ __('Banners') }}</flux:table.column>
                            <flux:table.column class="w-24">{{ __('Actions') }}</flux:table.column>
                        </flux:table.columns>

                        <flux:table.rows>
                            @foreach($groups as $group)
                                <flux:table.row :key="$group->id">
                                    <flux:table.cell>
                                        <div class="flex flex-col">
                                            <span class="font-medium">{{ $group->name }}</span>
                                            <code class="text-xs text-orange-600 dark:text-orange-400">{{ $group->slug }}</code>
                                        </div>
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        @if($group->is_active)
                                            <flux:badge size="sm" color="lime">{{ __('Active') }}</flux:badge>
                                        @else
                                            <flux:badge size="sm" color="red">{{ __('Inactive') }}</flux:badge>
                                        @endif
                                    </flux:table.cell>
                                    <flux:table.cell class="text-zinc-500 truncate max-w-xs">
                                        {{ $group->description ?? '-' }}
                                    </flux:table.cell>
                                    <flux:table.cell class="text-zinc-500 truncate">
                                        {{ $group->banners->count() ?? '-' }}
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        <div class="flex items-center gap-2 text-sm text-zinc-500">
                                            <div class="w-auto flex-shrink-0 rounded overflow-hidden">
                                                @if($group->banners->isNotEmpty())
                                                    <div class="flex space-x-2">
                                                        @foreach($group->banners->take(4) as $banner)
                                                            <img src="{{ asset('storage/' . $banner->image) }}" alt=""
                                                                class="w-20 h-14 object-cover rounded-lg">
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center">
                                                        <flux:icon.photo class="size-6 text-zinc-300" />
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </flux:table.cell>
                                    <flux:table.cell>
                                        <div class="flex gap-1">
                                            <flux:button size="sm" variant="ghost" icon="pencil"
                                                :href="route('banner-manager.groups.edit', $group)" wire:navigate />
                                            <flux:button class="cursor-pointer" size="sm" variant="danger" color="red" icon="trash"
                                                wire:click="confirmDelete({{ $group->id }})" />
                                        </div>
                                    </flux:table.cell>
                                </flux:table.row>
                            @endforeach
                        </flux:table.rows>
                    </flux:table>
                @else
                    {{-- Grid View --}}
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach($groups as $group)
                            <div
                                class="grid grid-rows-subgrid row-span-4 border rounded-lg dark:border-zinc-700 overflow-hidden hover:shadow-md transition-shadow">
                                <div class="px-4 pt-4 flex items-start justify-between">
                                    <div>
                                        <h3 class="font-semibold text-lg">{{ $group->name }}</h3>
                                        <code
                                            class="text-xs px-2 py-0.5 bg-zinc-100 dark:bg-zinc-800 rounded text-orange-600 dark:text-orange-400">
                                                                    {{ $group->slug }}
                                                                </code>
                                    </div>
                                    @if($group->is_active)
                                        <flux:badge size="sm" color="lime">{{ __('Active') }}</flux:badge>
                                    @else
                                        <flux:badge size="sm" color="red">{{ __('Inactive') }}</flux:badge>
                                    @endif
                                </div>

                                @if($group->description)
                                    <p class="px-4 text-sm text-zinc-500 line-clamp-2">{{ $group->description }}</p>
                                @else
                                    <div class="px-4"></div>
                                @endif

                                <div class="px-4 flex flex-col items-center gap-2 text-sm text-zinc-500">
                                    <div class="w-full flex-shrink-0 rounded overflow-hidden">
                                        @if($group->banners->isNotEmpty())
                                            <div class="flex space-x-2 justify-end">
                                                @foreach($group->banners->take(4) as $banner)
                                                    <img src="{{ asset('storage/' . $banner->image) }}" alt=""
                                                        class="w-20 h-14 object-cover rounded-lg">
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <flux:icon.photo class="size-6 text-zinc-300" />
                                            </div>
                                        @endif
                                    </div>
                                    <p>{{ $group->banners->count() }} {{ __('banners') }}</p>
                                </div>

                                <div
                                    class="border-t dark:border-zinc-700 px-4 py-3 bg-zinc-50 dark:bg-zinc-800/50 flex justify-end space-x-2">
                                    <flux:button size="sm" variant="ghost" icon="pencil"
                                        :href="route('banner-manager.groups.edit', $group)" wire:navigate>
                                        {{ __('Manage') }}
                                    </flux:button>
                                    <flux:button class="cursor-pointer" size="sm" variant="danger" color="red" icon="trash"
                                        wire:click="confirmDelete({{ $group->id }})">
                                        {{ __('Delete') }}
                                    </flux:button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($groups->hasPages())
                    <div class="pt-4">
                        {{ $groups->links() }}
                    </div>
                @endif
            @endif
        </div>
    </flux:card>

    <flux:modal wire:model="showDeleteModal" class="max-w-md">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete Banner Group') }}</flux:heading>
                <flux:subheading>
                    {{ __('Are you sure you want to delete this group? All banners within it will also be deleted. This action cannot be undone.') }}
                </flux:subheading>
            </div>

            <div class="flex gap-2">
                <flux:spacer />
                <flux:button class="cursor-pointer" variant="ghost" wire:click="$set('showDeleteModal', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button class="cursor-pointer" variant="danger" wire:click="deleteGroup">{{ __('Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>
</div>