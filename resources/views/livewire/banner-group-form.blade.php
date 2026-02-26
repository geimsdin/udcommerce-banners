<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center gap-4">
        <flux:button variant="ghost" icon="arrow-left" :href="route('banner-manager.index')" wire:navigate />
        <div>
            <flux:heading size="xl">{{ $bannerGroup ? __('Edit Banner Group') : __('Create Banner Group') }}</flux:heading>
            <flux:subheading>{{ $bannerGroup ? __('Manage group and its banners') : __('Create a new banner group') }}</flux:subheading>
        </div>
    </div>

    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            {{ session('message') }}
        </flux:callout>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Main Content --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Group Details Card --}}
            <flux:card>
                <form wire:submit="save">
                    <div class="space-y-6">
                        <flux:heading size="lg">{{ __('Group Details') }}</flux:heading>

                        <div class="grid gap-4 md:grid-cols-2">
                            <flux:input
                                wire:model.live="name"
                                :label="__('Name')"
                                :placeholder="__('Group name')"
                                required
                            />

                            <flux:input
                                wire:model="slug"
                                :label="__('Slug')"
                                placeholder="group-slug"
                                required
                            />
                        </div>

                        <flux:textarea
                            wire:model="description"
                            :label="__('Description')"
                            :placeholder="__('Optional description for this group')"
                            rows="2"
                        />

                        <div class="flex items-center justify-between">
                            <flux:checkbox wire:model.live="is_active" :label="__('Active (visible on site)')" />

                            <flux:button variant="primary" type="submit" wire:loading.attr="disabled">
                                <span wire:loading.remove>{{ $bannerGroup ? __('Update Group') : __('Create Group') }}</span>
                                <span wire:loading>{{ __('Saving...') }}</span>
                            </flux:button>
                        </div>
                    </div>
                </form>
            </flux:card>

            {{-- Banners Section (only when editing) --}}
            @if($bannerGroup)
                <flux:card>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <flux:heading size="lg">{{ __('Banners') }}</flux:heading>
                            <flux:button variant="primary" size="sm" icon="plus" :href="route('banner-manager.banners.create', $bannerGroup)" wire:navigate>
                                {{ __('Add Banner') }}
                            </flux:button>
                        </div>

                        @if($banners->isEmpty())
                            <div class="text-center py-8 text-zinc-500">
                                <flux:icon.photo class="mx-auto size-12 text-zinc-300 dark:text-zinc-600" />
                                <p class="mt-2">{{ __('No banners yet. Add your first banner.') }}</p>
                            </div>
                        @else
                            <div
                                class="space-y-3"
                                wire:sort="reorderBanners"
                            >
                                @foreach($banners as $banner)
                                    <div
                                        wire:sort:item="{{ $banner->id }}"
                                        wire:key="banner-{{ $banner->id }}"
                                        class="flex items-center gap-4 p-4 border rounded-lg dark:border-zinc-700 hover:bg-zinc-50 dark:hover:bg-zinc-800 bg-white dark:bg-zinc-900 group"
                                    >
                                        {{-- Drag Handle --}}
                                        <div wire:sort:handle class="cursor-move p-1 text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300">
                                            <flux:icon.bars-2 class="size-5" />
                                        </div>

                                        {{-- Image Preview --}}
                                        <div class="w-20 h-14 flex-shrink-0 rounded overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                            @if($banner->translations->first()?->image)
                                                <img src="{{ asset('storage/' . $banner->translations->first()->image) }}"
                                                     alt=""
                                                     class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center">
                                                    <flux:icon.photo class="size-6 text-zinc-300" />
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Banner Info --}}
                                        <div class="flex-1 min-w-0">
                                            <p class="font-medium truncate">
                                                {{ $banner->translations->first()?->title ?? __('Untitled Banner') }}
                                            </p>
                                            <div class="flex flex-wrap gap-1 mt-1">
                                                @if($banner->is_active)
                                                    <flux:badge size="sm" color="lime">{{ __('Active') }}</flux:badge>
                                                @else
                                                    <flux:badge size="sm" color="red">{{ __('Inactive') }}</flux:badge>
                                                @endif

                                                @if($banner->is_translatable)
                                                    <flux:badge size="sm" color="violet">{{ __('Multi-lang') }}</flux:badge>
                                                @else
                                                    <flux:badge size="sm" color="zinc">{{ __('Single') }}</flux:badge>
                                                @endif

                                                @if($banner->start_date || $banner->end_date)
                                                    <flux:badge size="sm" color="sky">
                                                        {{ $banner->start_date?->format('M d') }} - {{ $banner->end_date?->format('M d') }}
                                                    </flux:badge>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Actions --}}
                                        <div class="flex gap-1">
                                            <flux:button size="sm" variant="ghost" icon="pencil" :href="route('banner-manager.banners.edit', [$bannerGroup, $banner])" wire:navigate />
                                            <flux:button
                                                class="cursor-pointer"
                                                size="sm"
                                                variant="danger"
                                                icon="trash"
                                                wire:click="confirmDelete({{ $banner->id }})"
                                            />
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </flux:card>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            @if($bannerGroup)
                <flux:card>
                    <div class="space-y-4">
                        <flux:heading size="sm">{{ __('Usage') }}</flux:heading>
                        <div class="p-3 bg-zinc-100 dark:bg-zinc-800 rounded-lg">
                            <code class="text-sm font-mono text-violet-600 dark:text-violet-400">
                                @verbatim
                                    @cmsbanner('{{ $slug }}')
                                @endverbatim
                            </code>
                        </div>
                        <p class="text-xs text-zinc-500">{{ __('Use this directive in your Blade templates.') }}</p>
                    </div>
                </flux:card>

                <flux:card>
                    <div class="space-y-2">
                        <flux:heading size="sm">{{ __('Statistics') }}</flux:heading>
                        <div class="flex justify-between text-sm">
                            <span class="text-zinc-500">{{ __('Total Banners') }}</span>
                            <span class="font-medium">{{ $banners->count() }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-zinc-500">{{ __('Active Banners') }}</span>
                            <span class="font-medium">{{ $banners->where('is_active', true)->count() }}</span>
                        </div>
                    </div>
                </flux:card>
            @endif
        </div>
    </div>

    <flux:modal wire:model="showDeleteModal" class="max-w-md backdrop:bg-zinc-900/80 dark:backdrop:bg-black/80">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">{{ __('Delete Banner') }}</flux:heading>
                <flux:subheading>{{ __('Are you sure you want to delete this banner? This action cannot be undone.') }}</flux:subheading>
            </div>

            <div class="flex gap-2">
                <flux:spacer />
                <flux:button class="cursor-pointer" variant="ghost" wire:click="$set('showDeleteModal', false)">{{ __('Cancel') }}</flux:button>
                <flux:button class="cursor-pointer" variant="danger" wire:click="deleteBanner">{{ __('Delete') }}</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
