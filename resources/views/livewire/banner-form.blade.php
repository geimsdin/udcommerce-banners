<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center gap-4">
        <flux:button variant="ghost" icon="arrow-left" :href="route('banner-manager.groups.edit', $bannerGroup)" wire:navigate />
        <div>
            <flux:heading size="xl">{{ $banner ? __('Edit Banner') : __('Create Banner') }}</flux:heading>
            <flux:subheading>{{ __('In group:') }} {{ $bannerGroup->name }}</flux:subheading>
        </div>
    </div>

    @if(session()->has('message'))
        <flux:callout variant="success" icon="check-circle">
            {{ session('message') }}
        </flux:callout>
    @endif

    <form wire:submit="save" class="grid gap-6 lg:grid-cols-3">
        {{-- Main Content --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Banner Settings --}}
            <flux:card>
                <div class="space-y-6">
                    <flux:heading size="lg">{{ __('Banner Settings') }}</flux:heading>

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input
                            wire:model="sort_order"
                            :label="__('Sort Order')"
                            type="number"
                            min="0"
                        />

                        <div></div>

                        <flux:input
                            wire:model="start_date"
                            :label="__('Start Date')"
                            type="datetime-local"
                        />

                        <flux:input
                            wire:model="end_date"
                            :label="__('End Date')"
                            type="datetime-local"
                        />
                    </div>
                </div>
            </flux:card>

            {{-- Content Section --}}
            <flux:card>
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <flux:heading size="lg">{{ __('Content') }}</flux:heading>
                        @if($is_translatable)
                            <flux:tabs variant="segmented">
                                @foreach($locales as $locale)
                                    <flux:tab
                                        wire:click="$set('activeLocale', '{{ $locale }}')"
                                        :selected="$activeLocale === $locale"
                                    >
                                        {{ strtoupper($locale) }}
                                    </flux:tab>
                                @endforeach
                            </flux:tabs>
                        @endif
                    </div>

                    @if(!$is_translatable)
                        <flux:callout variant="info" icon="information-circle">
                            {{ __('This banner will show the same content in all languages.') }}
                        </flux:callout>
                    @endif

                    @php $currentLocale = $is_translatable ? $activeLocale : $defaultLocale; @endphp

                    <flux:input
                        wire:model="translations.{{ $currentLocale }}.title"
                        :label="__('Title') . ($is_translatable ? ' (' . strtoupper($currentLocale) . ')' : '')"
                        :placeholder="__('Banner title')"
                    />

                    <flux:textarea
                        wire:model="translations.{{ $currentLocale }}.description"
                        :label="__('Description')"
                        :placeholder="__('Banner description')"
                        rows="3"
                    />

                    {{-- Image Upload --}}
                    <div>
                        <label class="block text-sm font-medium mb-2">{{ __('Image') }}</label>
                        <div class="border-2 border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg p-4">
                            @if(isset($images[$currentLocale]) && $images[$currentLocale])
                                <img src="{{ $images[$currentLocale]->temporaryUrl() }}" alt="Preview" class="w-full h-40 object-cover rounded-lg mb-4">
                            @elseif(isset($translations[$currentLocale]['image']) && $translations[$currentLocale]['image'])
                                <div class="relative grid mb-4">
                                    <img src="{{ asset('storage/' . $translations[$currentLocale]['image']) }}"
                                         alt=""
                                         class="w-full h-40 object-cover rounded-lg">
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center py-8">
                                    <flux:icon.photo class="size-12 text-zinc-300 dark:text-zinc-600" />
                                </div>
                            @endif

                            <div x-data class="grid grid-cols-4 gap-2">
                                <flux:button variant="ghost" class="w-full cursor-pointer col-span-3" x-on:click="$refs.fileInput{{ $currentLocale }}.click()">
                                    {{ __('Upload Image') }}
                                </flux:button>
                                <input
                                    type="file"
                                    wire:model="images.{{ $currentLocale }}"
                                    class="hidden"
                                    accept="image/*"
                                    x-ref="fileInput{{ $currentLocale }}"
                                >
                                <flux:button
                                        variant="filled"
                                        icon="trash"
                                        wire:click="removeImage('{{ $currentLocale }}')"
                                        class="cursor-pointer !bg-red-500 hover:!bg-red-600 col-span-1"
                                > {{ __('Remove Image') }}</flux:button>
                            </div>
                            <p class="text-xs text-zinc-500 text-center mt-2">PNG, JPG up to 2MB</p>

                            @if(isset($images[$currentLocale]) && $images[$currentLocale])
                                <flux:button
                                    variant="primary"
                                    wire:click="uploadImage('{{ $currentLocale }}')"
                                    class="w-full mt-2 cursor-pointer"
                                >
                                    {{ __('Confirm Upload') }}
                                </flux:button>
                            @endif

                            <div wire:loading wire:target="images.{{ $currentLocale }}" class="text-center text-sm text-zinc-500 mt-2">
                                {{ __('Loading...') }}
                            </div>
                        </div>
                        @error("images.{$currentLocale}")
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <flux:input
                        wire:model="translations.{{ $currentLocale }}.link_url"
                        :label="__('Link URL')"
                        :placeholder="__('https://...')"
                        type="url"
                    />

                    <div class="grid gap-4 md:grid-cols-2">
                        <flux:input
                            wire:model="translations.{{ $currentLocale }}.button_text"
                            :label="__('Button Text')"
                            :placeholder="__('Click here')"
                        />

                        <flux:input
                            wire:model="translations.{{ $currentLocale }}.alt_text"
                            :label="__('Alt Text')"
                            :placeholder="__('Image description for SEO')"
                        />
                    </div>
                </div>
            </flux:card>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Status --}}
            <flux:card>
                <div class="space-y-4">
                    <flux:heading size="sm">{{ __('Status') }}</flux:heading>

                    <flux:checkbox wire:model.live="is_active" :label="__('Active (visible on site)')" />

                    <flux:checkbox wire:model.live="is_translatable" :label="__('Enable translations for different languages')" />

                    <flux:separator />

                    <flux:button variant="primary" type="submit" class="w-full cursor-pointer" wire:loading.attr="disabled">
                        <span wire:loading.remove>{{ $banner ? __('Update Banner') : __('Create Banner') }}</span>
                        <span wire:loading>{{ __('Saving...') }}</span>
                    </flux:button>

                    <flux:button variant="ghost" class="w-full" :href="route('banner-manager.groups.edit', $bannerGroup)" wire:navigate>
                        {{ __('Cancel') }}
                    </flux:button>
                </div>
            </flux:card>
        </div>
    </form>
</div>
