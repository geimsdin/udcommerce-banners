<flux:input
    wire:model="translations.{{ $locale }}.title"
    :label="__('Title') . ($is_translatable ? ' (' . strtoupper($locale) . ')' : '')"
    :placeholder="__('Banner title')"
/>

<flux:textarea
    wire:model="translations.{{ $locale }}.description"
    :label="__('Description') . ($is_translatable ? ' (' . strtoupper($locale) . ')' : '')"
    :placeholder="__('Banner description')"
    rows="3"
/>

<flux:separator />

<flux:heading size="sm">{{ __('Image') }} {{ $is_translatable ? '(' . strtoupper($locale) . ')' : '' }}</flux:heading>

<div class="border-2 border-dashed border-zinc-200 dark:border-zinc-700 rounded-lg p-4">
    @if(isset($translations[$locale]['image']) && $translations[$locale]['image'])
        <div class="relative">
            <img src="{{ asset('storage/' . $translations[$locale]['image']) }}"
                 alt=""
                 class="w-full h-32 object-cover rounded-lg mb-4">
            <flux:button
                size="sm"
                variant="danger"
                icon="trash"
                wire:click="removeImage('{{ $locale }}')"
                class="absolute top-2 right-2"
            />
        </div>
    @else
        <div class="flex flex-col items-center justify-center py-6">
            <flux:icon.photo class="size-10 text-zinc-300 dark:text-zinc-600" />
        </div>
    @endif

    <label class="cursor-pointer">
        <flux:button variant="ghost" as="span" class="w-full">
            {{ __('Upload Image') }}
        </flux:button>
        <input type="file" wire:model="images.{{ $locale }}" class="hidden" accept="image/*">
    </label>
    <p class="text-xs text-zinc-500 text-center mt-2">PNG, JPG up to 2MB</p>

    @if(isset($images[$locale]))
        <flux:button
            size="sm"
            variant="primary"
            wire:click="uploadImage('{{ $locale }}')"
            class="w-full mt-2"
        >
            {{ __('Confirm Upload') }}
        </flux:button>
    @endif
</div>

@error("images.{$locale}")
    <p class="text-sm text-red-500">{{ $message }}</p>
@enderror

<flux:separator />

<flux:input
    wire:model="translations.{{ $locale }}.alt_text"
    :label="__('Alt Text')"
    :placeholder="__('Image alt text for SEO')"
/>

<flux:input
    wire:model="translations.{{ $locale }}.link_url"
    :label="__('Link URL')"
    :placeholder="__('https://...')"
    type="url"
/>

<flux:input
    wire:model="translations.{{ $locale }}.button_text"
    :label="__('Button Text')"
    :placeholder="__('Click here')"
/>
